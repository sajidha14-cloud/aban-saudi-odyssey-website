using System;
using System.Net.Http;
using System.Threading.Tasks;

class Program
{
    static async Task Main()
    {
        const string bridgeUrl = "http://127.0.0.1:8787/launch-game";
        using var client = new HttpClient();

        try
        {
            Console.WriteLine("Asking Go bridge to open Saudi Odyssey Runner...");
            HttpResponseMessage response = await client.GetAsync(bridgeUrl);
            string reply = await response.Content.ReadAsStringAsync();
            Console.WriteLine(reply);
        }
        catch (Exception ex)
        {
            Console.WriteLine("Could not reach Go bridge. Make sure launcher_server.go is running.");
            Console.WriteLine($"Error: {ex.Message}");
        }
    }
}