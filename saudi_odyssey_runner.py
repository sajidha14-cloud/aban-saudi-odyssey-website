import io
import math
import os
import random
import struct
import sys
import wave

import pygame

pygame.init()
try:
    pygame.mixer.init()
except pygame.error:
    pass

WIDTH, HEIGHT = 900, 360
GROUND_Y = 285
FPS = 60

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
ASSETS_DIR = os.path.join(BASE_DIR, "game_assets")
os.makedirs(ASSETS_DIR, exist_ok=True)


def load_scaled_image(filename: str, size: tuple[int, int]):
    path = os.path.join(ASSETS_DIR, filename)
    if not os.path.exists(path):
        return None
    try:
        img = pygame.image.load(path).convert_alpha()
        return pygame.transform.smoothscale(img, size)
    except pygame.error:
        return None


def make_tone_sound(freq_hz: float, duration_s: float = 0.14, volume: float = 0.25):
    sample_rate = 22050
    n_samples = int(sample_rate * duration_s)
    buf = io.BytesIO()
    with wave.open(buf, "wb") as wf:
        wf.setnchannels(1)
        wf.setsampwidth(2)
        wf.setframerate(sample_rate)
        for i in range(n_samples):
            t = i / sample_rate
            env = max(0.0, 1.0 - (i / n_samples))
            sample = int(32767 * volume * env * math.sin(2 * math.pi * freq_hz * t))
            wf.writeframesraw(struct.pack("<h", sample))
    buf.seek(0)
    return pygame.mixer.Sound(buf)


screen = pygame.display.set_mode((WIDTH, HEIGHT))
pygame.display.set_caption("Aban's Saudi Odyssey — Offline Tourist Runner")
clock = pygame.time.Clock()

font_title = pygame.font.SysFont("arial", 22, bold=True)
font_ui = pygame.font.SysFont("arial", 16, bold=True)
font_small = pygame.font.SysFont("arial", 12, bold=True)

SKY_DAY = (247, 244, 236)
SAND_COLOR = (218, 185, 129)
GROUND_LINE = (70, 55, 38)
PURPLE = (142, 68, 173)
DARK = (34, 34, 34)
GOLD = (212, 160, 23)
AIRPORT_RED = (183, 28, 28)
AIRPORT_BLUE = (25, 118, 210)

LANDMARKS = ["AlUla", "Diriyah", "Red Sea", "Riyadh", "Abha", "Taif"]

collect_sfx = make_tone_sound(880, 0.12, 0.22)
hit_airport_sfx = make_tone_sound(190, 0.35, 0.30)


class Tourist:
    def __init__(self):
        self.x = 110
        self.y = GROUND_Y
        self.w = 42
        self.h = 54
        self.duck_h = 32
        self.vy = 0.0
        self.gravity = 2200.0
        self.jump_vel = -740.0
        self.on_ground = True
        self.ducking = False
        self.step_phase = 0.0
        self.stand_img = load_scaled_image("tourist_game.png", (self.w, self.h))
        self.duck_img = load_scaled_image("tourist_game.png", (self.w, self.duck_h))

    def jump(self):
        if self.on_ground:
            self.vy = self.jump_vel
            self.on_ground = False

    def set_duck(self, active: bool):
        self.ducking = active and self.on_ground

    def update(self, dt: float):
        if not self.on_ground:
            self.vy += self.gravity * dt
            self.y += self.vy * dt
            if self.y >= GROUND_Y:
                self.y = GROUND_Y
                self.vy = 0.0
                self.on_ground = True
        self.step_phase += dt * 14.0

    def rect(self) -> pygame.Rect:
        current_h = self.duck_h if self.ducking else self.h
        top = self.y - current_h
        return pygame.Rect(self.x, top, self.w, current_h)

    def draw(self, surf: pygame.Surface):
        r = self.rect()
        sprite = self.duck_img if self.ducking else self.stand_img
        if sprite is not None:
            surf.blit(sprite, r.topleft)
            return

        pygame.draw.rect(surf, PURPLE, (r.x + 6, r.y + 12, r.w - 12, r.h - 12), border_radius=4)
        pygame.draw.circle(surf, (240, 196, 158), (r.centerx, r.y + 8), 8)
        pygame.draw.line(surf, GOLD, (r.centerx - 13, r.y + 3), (r.centerx + 13, r.y + 3), 4)
        leg_offset = int(math.sin(self.step_phase) * 6) if self.on_ground and not self.ducking else 0
        pygame.draw.line(surf, DARK, (r.x + 11, r.bottom), (r.x + 11 + leg_offset, GROUND_Y + 6), 3)
        pygame.draw.line(surf, DARK, (r.x + 23, r.bottom), (r.x + 23 - leg_offset, GROUND_Y + 6), 3)


class LandmarkItem:
    def __init__(self, x: float, y: float, label: str):
        self.x = x
        self.y = y
        self.label = label
        self.size = 38
        self.radius = self.size // 2
        self.collected = False
        self.sprite = (
            load_scaled_image("landmark_game.png", (self.size, self.size))
            or load_scaled_image("landmark_game..png", (self.size, self.size))
        )

    def update(self, speed: float, dt: float):
        self.x -= speed * dt

    def rect(self) -> pygame.Rect:
        return pygame.Rect(self.x - self.radius, self.y - self.radius, self.size, self.size)

    def draw(self, surf: pygame.Surface):
        if self.collected:
            return
        r = self.rect()
        if self.sprite is not None:
            surf.blit(self.sprite, r.topleft)
        else:
            pygame.draw.circle(surf, GOLD, (int(self.x), int(self.y)), self.radius)
            pygame.draw.circle(surf, DARK, (int(self.x), int(self.y)), self.radius, 2)

        txt = font_small.render(self.label, True, DARK)
        surf.blit(txt, (int(self.x) - txt.get_width() // 2, r.top - 16))


class AirportHazard:
    def __init__(self, x: float, elevated: bool = False):
        self.x = x
        self.w = 64
        self.h = 52 if not elevated else 36
        self.y = (GROUND_Y - self.h) if not elevated else (GROUND_Y - 78)
        self.sprite = load_scaled_image("airport_game.png", (self.w, self.h))

    def update(self, speed: float, dt: float):
        self.x -= speed * dt

    def rect(self) -> pygame.Rect:
        return pygame.Rect(self.x, self.y, self.w, self.h)

    def draw(self, surf: pygame.Surface):
        r = self.rect()
        if self.sprite is not None:
            surf.blit(self.sprite, r.topleft)
        else:
            pygame.draw.rect(surf, AIRPORT_BLUE, r, border_radius=4)
            pygame.draw.rect(surf, AIRPORT_RED, r, 2, border_radius=4)
            pygame.draw.line(surf, (255, 255, 255), (r.x + 10, r.centery), (r.x + r.w - 10, r.centery), 3)

        lbl = font_small.render("AIRPORT", True, AIRPORT_RED if self.sprite else (255, 255, 255))
        surf.blit(lbl, (r.centerx - lbl.get_width() // 2, r.y - 15))


def run_game():
    tourist = Tourist()
    landmarks: list[LandmarkItem] = []
    airports: list[AirportHazard] = []

    speed = 310.0
    distance_score = 0.0
    landmark_score = 0
    best_score = 0
    spawn_timer = 1.1
    game_over = False
    game_over_reason = ""
    muted = False

    def reset():
        nonlocal tourist, landmarks, airports, speed, distance_score, landmark_score, spawn_timer, game_over, game_over_reason
        tourist = Tourist()
        landmarks = []
        airports = []
        speed = 310.0
        distance_score = 0.0
        landmark_score = 0
        spawn_timer = 0.9
        game_over = False
        game_over_reason = ""

    while True:
        dt = min(clock.tick(FPS) / 1000.0, 0.05)

        for event in pygame.event.get():
            if event.type == pygame.QUIT:
                pygame.quit()
                sys.exit()
            if event.type == pygame.KEYDOWN:
                if event.key in (pygame.K_SPACE, pygame.K_UP, pygame.K_w):
                    if game_over:
                        reset()
                    else:
                        tourist.jump()
                elif event.key in (pygame.K_DOWN, pygame.K_s):
                    tourist.set_duck(True)
                elif event.key == pygame.K_r and game_over:
                    reset()
                elif event.key == pygame.K_m:
                    muted = not muted
            elif event.type == pygame.KEYUP:
                if event.key in (pygame.K_DOWN, pygame.K_s):
                    tourist.set_duck(False)

        if not game_over:
            speed = min(680.0, speed + 8.0 * dt)
            distance_score += speed * dt * 0.04
            tourist.update(dt)

            spawn_timer -= dt
            if spawn_timer <= 0:
                spawn_x = WIDTH + 40
                elevated_airport = random.random() < 0.25
                airports.append(AirportHazard(spawn_x, elevated=elevated_airport))

                lm_y = GROUND_Y - (85 if random.random() < 0.6 else 22)
                lm_x = spawn_x + random.randint(90, 180)
                landmarks.append(LandmarkItem(lm_x, lm_y, random.choice(LANDMARKS)))

                spawn_timer = random.uniform(1.15, 1.85) * (310.0 / speed)

            t_rect = tourist.rect()

            for lm in landmarks:
                lm.update(speed, dt)
                if not lm.collected and t_rect.colliderect(lm.rect()):
                    lm.collected = True
                    landmark_score += 25
                    if not muted:
                        collect_sfx.play()

            for ap in airports:
                ap.update(speed, dt)
                if t_rect.colliderect(ap.rect()):
                    game_over = True
                    game_over_reason = "Hit an AIRPORT — you got flown out of Saudi Arabia!"
                    if not muted:
                        hit_airport_sfx.play()

            landmarks = [lm for lm in landmarks if lm.x > -60 and not lm.collected]
            airports = [ap for ap in airports if ap.x > -80]

            total_score = int(distance_score) + landmark_score
            if total_score > best_score:
                best_score = total_score
        else:
            total_score = int(distance_score) + landmark_score

        screen.fill(SKY_DAY)
        pygame.draw.rect(screen, SAND_COLOR, (0, GROUND_Y, WIDTH, HEIGHT - GROUND_Y))
        pygame.draw.line(screen, GROUND_LINE, (0, GROUND_Y), (WIDTH, GROUND_Y), 3)

        for lm in landmarks:
            lm.draw(screen)
        for ap in airports:
            ap.draw(screen)
        tourist.draw(screen)

        hud_text = f"Score: {total_score:04d}   Best: {best_score:04d}   Landmarks: {landmark_score // 25}   [M: Mute]"
        screen.blit(font_ui.render(hud_text, True, DARK), (18, 14))
        help_text = "SPACE/UP: Jump   DOWN: Duck   Avoid AIRPORTs, collect KSA places!"
        screen.blit(font_small.render(help_text, True, (90, 90, 90)), (18, 38))

        if game_over:
            overlay = pygame.Surface((WIDTH, HEIGHT), pygame.SRCALPHA)
            overlay.fill((34, 34, 34, 175))
            screen.blit(overlay, (0, 0))

            msg1 = font_title.render(game_over_reason, True, (255, 255, 255))
            msg2 = font_ui.render(f"Final Score: {total_score} — Press SPACE or R to run again", True, (255, 235, 130))
            screen.blit(msg1, (WIDTH // 2 - msg1.get_width() // 2, HEIGHT // 2 - 34))
            screen.blit(msg2, (WIDTH // 2 - msg2.get_width() // 2, HEIGHT // 2 + 8))

        pygame.display.flip()


if __name__ == "__main__":
    run_game()