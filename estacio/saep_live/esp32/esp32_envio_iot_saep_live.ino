#include <WiFi.h>
#include <HTTPClient.h>
const char* ssid = "SEU_WIFI";
const char* password = "SUA_SENHA";
const char* servidor = "http://SEU_IP/saep_live/api/receber_iot.php";
void setup(){ Serial.begin(115200); WiFi.begin(ssid,password); while(WiFi.status()!=WL_CONNECTED){ delay(500); Serial.print("."); } Serial.println("WiFi conectado"); }
void loop(){
  if(WiFi.status()==WL_CONNECTED){
    HTTPClient http; http.begin(servidor); http.addHeader("Content-Type","application/x-www-form-urlencoded");
    float temperatura = 24.0 + random(0,100)/10.0; float umidade = 55.0 + random(0,200)/10.0;
    String status = temperatura > 30 ? "alerta" : "normal";
    String body = "api_key=SENAI-IOT-123&dispositivo=ESP32-LAB-01&temperatura="+String(temperatura)+"&umidade="+String(umidade)+"&status="+status;
    int code=http.POST(body); Serial.println(code); http.end();
  }
  delay(5000);
}
