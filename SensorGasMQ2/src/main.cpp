#include <Arduino.h>
#include <WiFi.h>
#include <HTTPClient.h>

// Informasi WiFi kamu
const char *ssid = "Naila";         // Ganti dengan SSID WiFi kamu
const char *password = "naila1802"; // Ganti dengan password WiFi kamu

// URL API endpoint untuk menyimpan pembacaan gas
// Pastikan tidak ada spasi di awal atau akhir URL
const char *serverUrl = "http://0f99-175-45-191-14.ngrok-free.app/api/gas-readings";

// ID unik untuk perangkat ini. Pastikan setiap perangkat memiliki ID berbeda.
// Anda bisa menyimpan ini di EEPROM atau mengaturnya secara statis.
const char *DEVICE_ID = "ESP32-GasSensor-001"; // Ganti dengan ID unik perangkat Anda

// Pin definisi untuk ESP32 (sesuai yang Anda berikan)
const int MQ2_ADC_PIN = 34;    // Pin Analog untuk sensor MQ-2
const int LED_RED_PIN = 23;    // Indikator bahaya
const int LED_YELLOW_PIN = 19; // Indikator waspada
const int LED_GREEN_PIN = 18;  // Indikator aman
const int BUZZER_PIN = 22;     // Buzzer alarm

// Batas ambang nilai analog sensor gas
// Nilai-nilai ini harus disesuaikan berdasarkan kalibrasi sensor MQ-2 Anda
// dan korelasi dengan tingkat gas sebenarnya.
// Jika Anda ingin backend yang menentukan status berdasarkan nilai PPM,
// maka nilai-nilai threshold ini (GAS_THRESHOLD_HIGH/MEDIUM) hanya untuk indikasi LED lokal
// dan tidak perlu dikirim ke server sebagai 'status' dari perangkat.
const int GAS_THRESHOLD_HIGH = 850;   // Contoh nilai analog untuk level gas tinggi
const int GAS_THRESHOLD_MEDIUM = 800; // Contoh nilai analog untuk level gas sedang

void setup()
{
  Serial.begin(115200); // Inisialisasi komunikasi serial

  // Set pin-pin sebagai OUTPUT untuk LED dan Buzzer
  pinMode(LED_RED_PIN, OUTPUT);
  pinMode(LED_YELLOW_PIN, OUTPUT);
  pinMode(LED_GREEN_PIN, OUTPUT);
  pinMode(BUZZER_PIN, OUTPUT);
  // Set pin sensor sebagai INPUT
  pinMode(MQ2_ADC_PIN, INPUT);

  // Pastikan semua indikator mati saat memulai
  digitalWrite(LED_RED_PIN, LOW);
  digitalWrite(LED_YELLOW_PIN, LOW);
  digitalWrite(LED_GREEN_PIN, LOW);
  digitalWrite(BUZZER_PIN, LOW);

  // Inisialisasi koneksi WiFi
  Serial.print("Menghubungkan ke WiFi");
  WiFi.begin(ssid, password);
  // Tunggu sampai WiFi terhubung
  while (WiFi.status() != WL_CONNECTED)
  {
    delay(500);        // Tunggu 500ms
    Serial.print("."); // Cetak titik setiap 500ms
  }
  Serial.println("\nWiFi terhubung!");
  Serial.print("IP address: ");
  Serial.println(WiFi.localIP()); // Tampilkan IP lokal yang didapat
}

void loop()
{
  // Baca nilai analog dari sensor MQ-2
  int sensorValue = analogRead(MQ2_ADC_PIN);
  Serial.print("Nilai sensor gas (analog): ");
  Serial.println(sensorValue);

  // Reset semua indikator LED dan buzzer setiap loop
  digitalWrite(LED_RED_PIN, LOW);
  digitalWrite(LED_YELLOW_PIN, LOW);
  digitalWrite(LED_GREEN_PIN, LOW);
  digitalWrite(BUZZER_PIN, LOW);

  // Logika untuk mengontrol LED dan Buzzer berdasarkan nilai sensor
  // Ini adalah indikasi lokal di perangkat
  if (sensorValue > GAS_THRESHOLD_HIGH)
  {
    digitalWrite(LED_RED_PIN, HIGH);
    digitalWrite(BUZZER_PIN, HIGH); // Aktifkan buzzer
    Serial.println("Gas tinggi terdeteksi! ALARM AKTIF!");
  }
  else if (sensorValue > GAS_THRESHOLD_MEDIUM)
  {
    digitalWrite(LED_YELLOW_PIN, HIGH);
    Serial.println("Gas sedang terdeteksi. Harap berhati-hati.");
  }
  else
  {
    digitalWrite(LED_GREEN_PIN, HIGH);
    Serial.println("Gas rendah, kondisi aman.");
  }

  // Kirim data ke server Laravel hanya jika WiFi terhubung
  if (WiFi.status() == WL_CONNECTED)
  {
    HTTPClient http;
    http.begin(serverUrl); // Mulai koneksi HTTP ke server
    // Atur header Content-Type agar server tahu kita mengirim JSON
    http.addHeader("Content-Type", "application/json");

    // Buat payload JSON
    // Mengirim 'device_id' dan 'value' (sensorValue).
    // 'status' akan ditentukan oleh backend Laravel.
    String jsonData = "{";
    jsonData += "\"device_id\": \"" + String(DEVICE_ID) + "\","; // Tambahkan device_id
    jsonData += "\"value\": " + String(sensorValue);             // Ubah sensor_value menjadi value
    jsonData += "}";

    Serial.print("Mengirim data JSON: ");
    Serial.println(jsonData);

    // Lakukan POST request
    int httpResponseCode = http.POST(jsonData);

    // Periksa kode respons HTTP
    if (httpResponseCode > 0)
    {
      Serial.print("Kode Respons HTTP: ");
      Serial.println(httpResponseCode);
      String response = http.getString(); // Dapatkan respons dari server
      Serial.println("Respons dari server: " + response);
    }
    else
    {
      // Tangani error jika terjadi
      Serial.print("Error saat mengirim data, Kode: ");
      Serial.println(httpResponseCode);
      Serial.println(http.errorToString(httpResponseCode).c_str()); // Tampilkan deskripsi error
    }

    http.end(); // Akhiri koneksi HTTP
  }
  else
  {
    Serial.println("WiFi tidak terhubung, tidak dapat mengirim data.");
  }

  delay(5000); // Delay 5 detik sebelum pembacaan dan pengiriman berikutnya
}
