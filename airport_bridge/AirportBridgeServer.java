import com.sun.net.httpserver.Headers;
import com.sun.net.httpserver.HttpExchange;
import com.sun.net.httpserver.HttpServer;
import java.io.BufferedReader;
import java.io.File;
import java.io.IOException;
import java.io.InputStreamReader;
import java.io.OutputStream;
import java.net.InetSocketAddress;
import java.net.URLDecoder;
import java.nio.charset.StandardCharsets;

public class AirportBridgeServer {
    private static final String RUBY_SCRIPT_PATH = "C:\\xampp\\htdocs\\ksa_travel\\airport_bridge\\airports_data.rb";

    public static void main(String[] args) throws IOException {
        HttpServer server = HttpServer.create(new InetSocketAddress("127.0.0.1", 8788), 0);

        server.createContext("/airports", (HttpExchange exchange) -> {
            Headers headers = exchange.getResponseHeaders();
            headers.add("Access-Control-Allow-Origin", "*");
            headers.add("Access-Control-Allow-Methods", "GET, OPTIONS");
            headers.add("Access-Control-Allow-Headers", "Content-Type");
            headers.add("Content-Type", "application/json; charset=UTF-8");

            if ("OPTIONS".equalsIgnoreCase(exchange.getRequestMethod())) {
                exchange.sendResponseHeaders(204, -1);
                return;
            }

            String airline = extractQueryParam(exchange.getRequestURI().getRawQuery(), "airline");
            String jsonOutput = fetchAirportsFromRuby(airline);

            byte[] responseBytes = jsonOutput.getBytes(StandardCharsets.UTF_8);
            exchange.sendResponseHeaders(200, responseBytes.length);
            try (OutputStream os = exchange.getResponseBody()) {
                os.write(responseBytes);
            }
        });

        server.setExecutor(null);
        System.out.println("Java + Ruby Airport Bridge running at http://127.0.0.1:8788/airports");
        server.start();
    }

    private static String extractQueryParam(String rawQuery, String key) {
        if (rawQuery == null || rawQuery.isEmpty()) return "";
        for (String pair : rawQuery.split("&")) {
            String[] parts = pair.split("=", 2);
            if (parts.length == 2 && parts[0].equals(key)) {
                return URLDecoder.decode(parts[1], StandardCharsets.UTF_8);
            }
        }
        return "";
    }

    private static String fetchAirportsFromRuby(String airline) {
        ProcessBuilder pb = new ProcessBuilder("ruby", RUBY_SCRIPT_PATH, airline);
        pb.directory(new File("C:\\xampp\\htdocs\\ksa_travel\\airport_bridge"));
        pb.redirectErrorStream(true);

        StringBuilder sb = new StringBuilder();
        try {
            Process process = pb.start();
            try (BufferedReader reader = new BufferedReader(
                    new InputStreamReader(process.getInputStream(), StandardCharsets.UTF_8))) {
                String line;
                while ((line = reader.readLine()) != null) {
                    sb.append(line);
                }
            }
            process.waitFor();
        } catch (Exception e) {
            return "{\"airline\":\"\",\"airports\":[],\"error\":\"Ruby bridge error\"}";
        }

        String result = sb.toString().trim();
        return result.isEmpty() ? "{\"airline\":\"\",\"airports\":[]}" : result;
    }
}