require "json"

AIRLINE_AIRPORTS = {
  "Saudia" => [
    "King Abdulaziz",
    "King Khalid",
    "Dubai",
    "Cairo",
    "London Heathrow",
    "John F. Kennedy"
  ],
  "Riyadh Air" => [
    "Chhatrapati Shivaji Maharaj",
    "Dubai",
    "London Heathrow",
    "Ninoy Aquino",
    "Soekarno-Hatta",
    "Islamabad",
    "Allama Iqbal",
    "King Abdulaziz",
    "Cairo",
    "Hazrat Shahjalal",
    "Suvarnabhumi",
    "Adolfo Suárez Madrid–Barajas",
    "Kuala Lumpur"
  ],
  "flynas" => [
    "Dubai",
    "Cairo",
    "Istanbul",
    "Addis Ababa Bole",
    "King Khalid",
    "King Fahd",
    "King Abdulaziz",
    "Prince Mohammed bin Abdulaziz"
  ],
  "flyadeal" => [
    "Cairo",
    "King Fahd",
    "Damascus",
    "King Abdulaziz",
    "Istanbul",
    "Abha",
    "Prince Mohammed bin Abdulaziz",
    "King Khalid"
  ]
}.freeze

requested_airline = (ARGV[0] || "").strip
airports = AIRLINE_AIRPORTS[requested_airline] || []

puts JSON.generate({
  airline: requested_airline,
  airports: airports
})