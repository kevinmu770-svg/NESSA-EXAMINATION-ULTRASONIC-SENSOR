#include <WiFi.h>
#include <ArduinoJson.h>
#include <HTTPClient.h>

const char* ssid = "mu7";
const char* pass = "123456789";

// REMOVE SPACE AFTER http://
const char* servername = "http://192.168.137.1/kevin/insert.php";

// ESP32 Pins
#define TRIG_PIN 2
#define ECHO_PIN 4
#define RED_LED 15
#define BLUE_LED 5
#define YELLOW_LED 18

void setup() {

  Serial.begin(115200);

  pinMode(TRIG_PIN, OUTPUT);
  pinMode(ECHO_PIN, INPUT);

  pinMode(RED_LED, OUTPUT);
  pinMode(BLUE_LED, OUTPUT);
  pinMode(YELLOW_LED, OUTPUT);

  // Connect WiFi
  WiFi.begin(ssid, pass);

  Serial.print("Connecting to WiFi");

  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }

  Serial.println();
  Serial.println("WiFi Connected!");
  Serial.print("ESP32 IP: ");
  Serial.println(WiFi.localIP());
}

void loop() {

  // Trigger sensor
  digitalWrite(TRIG_PIN, LOW);
  delayMicroseconds(2);

  digitalWrite(TRIG_PIN, HIGH);
  delayMicroseconds(10);
  digitalWrite(TRIG_PIN, LOW);

  // Read echo
  long duration = pulseIn(ECHO_PIN, HIGH);

  // Calculate distance
  float distance = duration * 0.034 / 2;

  Serial.print("Distance: ");
  Serial.print(distance);
  Serial.println(" cm");

  // Send data to database
  if (WiFi.status() == WL_CONNECTED) {

    WiFiClient client;
    HTTPClient http;

    http.begin(client, servername);

    http.addHeader("Content-Type", "application/json");

    // Create JSON
    StaticJsonDocument<200> doc;

    doc["Device_name"] = "ESP32";
    doc["Distance"] = distance;

    String jsonData;

    serializeJson(doc, jsonData);

    Serial.println(jsonData);

    // Send POST request
    int response = http.POST(jsonData);

    Serial.print("HTTP Response code: ");
    Serial.println(response);

    // Read server response
    String responseBody = http.getString();

    Serial.println("Server response:");
    Serial.println(responseBody);

    http.end();

  } else {

    Serial.println("WiFi disconnected");
  }

  // LED Conditions
  if (distance <= 10) {

    digitalWrite(RED_LED, HIGH);
    digitalWrite(BLUE_LED, LOW);
    digitalWrite(YELLOW_LED, LOW);

  }
  else if (distance > 10 && distance <= 30) {

    digitalWrite(RED_LED, LOW);
    digitalWrite(BLUE_LED, HIGH);
    digitalWrite(YELLOW_LED, LOW);

  }
  else if (distance > 30) {

    digitalWrite(RED_LED, LOW);
    digitalWrite(BLUE_LED, LOW);
    digitalWrite(YELLOW_LED, HIGH);

  }

  delay(2000);
}