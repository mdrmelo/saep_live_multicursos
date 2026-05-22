#include <WiFi.h>
#include <HTTPClient.h>

const char* ssid = "SEU_WIFI";
const char* password = "SUA_SENHA";

String servidor = "http://SEU_IP:81/saep_live/api/esp32_presenca.php";
String token = "SENAI123";

void setup() {
  Serial.begin(115200);
  WiFi.begin(ssid, password);

  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }

  Serial.println("WiFi conectado");
}

void loop() {
  if (WiFi.status() == WL_CONNECTED) {
    HTTPClient http;

    http.begin(servidor);
    http.addHeader("Content-Type", "application/x-www-form-urlencoded");

    String dados = "token=" + token +
                   "&matricula=AUT0001" +
                   "&dispositivo=ESP32_LAB01" +
                   "&temperatura=25.4" +
                   "&umidade=60";

    int code = http.POST(dados);
    Serial.println(code);
    Serial.println(http.getString());

    http.end();
  }

  delay(10000);
}
