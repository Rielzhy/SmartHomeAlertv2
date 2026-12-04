/*
  Smart Home Alert - ESP32 / ESP8266
  Sensor : DHT22 (suhu) + HC-SR04 (jarak), output: buzzer aktif.
  Library: "DHT sensor library" (Adafruit) + "Adafruit Unified Sensor".

  PENTING: pin ECHO HC-SR04 mengeluarkan 5V. Pasang pembagi tegangan
  (mis. 1k seri + 2k ke GND) sebelum masuk ke pin ESP.
*/
#include <DHT.h>
#if defined(ESP8266)
  #include <ESP8266WiFi.h>
  #include <ESP8266HTTPClient.h>
#else
  #include <WiFi.h>
  #include <HTTPClient.h>
#endif
#include <WiFiClientSecure.h>

// ===== ISI BAGIAN INI =====
const char* WIFI_SSID    = "NAMA_WIFI";
const char* WIFI_PASS    = "PASSWORD_WIFI";
// Uji lokal: http://IP-LAPTOP:8000/api/readings (BUKAN localhost / 127.0.0.1)
const char* API_URL      = "http://192.168.1.10:8000/api/readings";
const char* DEVICE_TOKEN = "TOKEN_DARI_HALAMAN_ALAT";

#if defined(ESP8266)
  const int PIN_DHT = D2, PIN_TRIG = D5, PIN_ECHO = D6, PIN_BUZZER = D7;
#else
  const int PIN_DHT = 4, PIN_TRIG = 5, PIN_ECHO = 18, PIN_BUZZER = 19;
#endif

// Batas lokal: alarm tetap bunyi walau internet putus.
// Nilainya diperbarui otomatis dari server.
float tempThreshold = 45.0;
const unsigned long INTERVAL_MS = 5000;

DHT dht(PIN_DHT, DHT22);
unsigned long lastSend = 0;
bool serverAlarm = false;
bool localAlarm = false;

float readDistanceCm() {
  digitalWrite(PIN_TRIG, LOW);
  delayMicroseconds(2);
  digitalWrite(PIN_TRIG, HIGH);
  delayMicroseconds(10);
  digitalWrite(PIN_TRIG, LOW);
  unsigned long us = pulseIn(PIN_ECHO, HIGH, 30000UL);
  return us == 0 ? -1 : us * 0.0343 / 2.0;
}

void connectWifi() {
  if (WiFi.status() == WL_CONNECTED) return;
  WiFi.begin(WIFI_SSID, WIFI_PASS);
  for (int i = 0; i < 20 && WiFi.status() != WL_CONNECTED; i++) delay(500);
}

void sendReading(float temp, float dist) {
  connectWifi();
  if (WiFi.status() != WL_CONNECTED) { serverAlarm = false; return; }

  WiFiClient plain;
  WiFiClientSecure secure;
  // Sertifikat TIDAK diverifikasi: cukup untuk demo. Untuk pemakaian nyata,
  // pasang sertifikat root server Anda dengan setCACert / setTrustAnchors.
  secure.setInsecure();

  HTTPClient http;
  bool https = String(API_URL).startsWith("https://");
  if (!http.begin(https ? static_cast<WiFiClient&>(secure) : plain, API_URL)) return;
  http.setTimeout(5000);
  http.addHeader("Content-Type", "application/json");
  http.addHeader("Accept", "application/json");
  http.addHeader("Authorization", String("Bearer ") + DEVICE_TOKEN);

  String body = "{\"temperature\":" + String(temp, 1);
  if (dist >= 0 && dist <= 1000) body += ",\"distance_cm\":" + String(dist, 1);
  body += "}";

  int code = http.POST(body);
  Serial.printf("POST %s -> %d\n", body.c_str(), code);

  if (code == 201) {
    String res = http.getString();
    serverAlarm = res.indexOf("\"alarm\":true") >= 0;
    int i = res.indexOf("\"temp_threshold\":");
    if (i >= 0) tempThreshold = res.substring(i + 17).toFloat();
  } else {
    serverAlarm = false;
  }
  http.end();
}

void setup() {
  Serial.begin(115200);
  pinMode(PIN_TRIG, OUTPUT);
  pinMode(PIN_ECHO, INPUT);
  pinMode(PIN_BUZZER, OUTPUT);
  dht.begin();
  WiFi.mode(WIFI_STA);
  connectWifi();
}

void loop() {
  if (millis() - lastSend >= INTERVAL_MS) {
    lastSend = millis();
    float temp = dht.readTemperature();
    float dist = readDistanceCm();
    if (isnan(temp)) {
      Serial.println("Gagal membaca DHT22, cek kabel.");
    } else {
      localAlarm = temp >= tempThreshold;
      digitalWrite(PIN_BUZZER, localAlarm || serverAlarm ? HIGH : LOW);
      sendReading(temp, dist);
    }
    digitalWrite(PIN_BUZZER, localAlarm || serverAlarm ? HIGH : LOW);
  }
  delay(10);
}
