package main

import (
	"fmt"
	"net/http"
	"os/exec"
	"sync"
)

var (
	gameMu      sync.Mutex
	runningGame *exec.Cmd
)

func withCORS(next http.HandlerFunc) http.HandlerFunc {
	return func(w http.ResponseWriter, r *http.Request) {
		w.Header().Set("Access-Control-Allow-Origin", "*")
		w.Header().Set("Access-Control-Allow-Methods", "GET, POST, OPTIONS")
		w.Header().Set("Access-Control-Allow-Headers", "Content-Type")

		if r.Method == http.MethodOptions {
			w.WriteHeader(http.StatusNoContent)
			return
		}

		next(w, r)
	}
}

func launchPythonGame(w http.ResponseWriter, r *http.Request) {
	w.Header().Set("Content-Type", "text/html; charset=utf-8")

	gameMu.Lock()
	defer gameMu.Unlock()

	if runningGame != nil && runningGame.Process != nil && runningGame.ProcessState == nil {
		fmt.Fprintln(w, "<h3>Saudi Odyssey Runner is already open!</h3><p>Check your taskbar for the game window.</p>")
		return
	}

	cmd := exec.Command("python", "saudi_odyssey_runner.py")
	cmd.Dir = `C:\xampp\htdocs\ksa_travel`

	if err := cmd.Start(); err != nil {
		w.WriteHeader(http.StatusInternalServerError)
		fmt.Fprintf(w, "<h3>Could not start game:</h3><pre>%v</pre>", err)
		return
	}

	runningGame = cmd
	go func() {
		_ = cmd.Wait()
		gameMu.Lock()
		runningGame = nil
		gameMu.Unlock()
	}()

	fmt.Fprintln(w, "<h3>Game Launched!</h3><p>Look for the <b>Aban's Saudi Odyssey</b> window on your screen.</p>")
}

func main() {
	http.HandleFunc("/launch-game", withCORS(launchPythonGame))
	fmt.Println("Go Game Bridge is running at http://127.0.0.1:8787")
	_ = http.ListenAndServe("127.0.0.1:8787", nil)
}