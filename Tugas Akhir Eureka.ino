#include <WiFi.h>
#include <MQTT.h>
#include <NusabotSimpleTimer.h>
#include "DHTesp.h"

DHTesp dhtSensor1;
DHTesp dhtSensor2;   
DHTesp dhtSensor3;

WiFiClient net;
MQTTClient client;
NusabotSimpleTimer timer;

String SerialNumber= "12345678";

const char ssid[] = "Wokwi-GUEST";
const char pass[] = "";

// Variabel Pin GPIO
const int pinMerah = 27;
const int pinHijau = 26;
const int pinBiru = 25;
const int pinLED = 32;
const int lampu1 = 33;
const int lampu2 = 14;
const int lampu3 = 12;

void setup() {
  Serial.begin(115200);
  pinMode(pinMerah, OUTPUT);
  pinMode(pinHijau, OUTPUT);
  pinMode(pinBiru, OUTPUT);
  pinMode(pinLED, OUTPUT);
  pinMode(lampu1, OUTPUT);
  pinMode(lampu2, OUTPUT);
  pinMode(lampu3, OUTPUT);

  dhtSensor1.setup(21, DHTesp::DHT22);
  dhtSensor2.setup(22, DHTesp::DHT22); 
  dhtSensor3.setup(23, DHTesp::DHT22); 

  WiFi.begin(ssid, pass);
  client.begin("euryan.cloud.shiftr.io", net);

  client.onMessage(subscribe); // Mengekseskusi fungsi "subscribe" setiap kali ada data yang diterima
  timer.setInterval(2000, publish);

  connect();
}

void loop() {
  sensordht();
  client.loop();
  timer.run();

  // Fitur reconnect
  if(!client.connected()){
    connect();
  }

  delay(10);
}

void rgb(bool red, bool green, bool blue){
  digitalWrite(pinMerah, red);
  digitalWrite(pinHijau, green);
  digitalWrite(pinBiru, blue);
}

void connect(){
  rgb(1,0,0); // Merah
  while(WiFi.status() != WL_CONNECTED){
    delay(500);
  }
  rgb(0,1,0); // Hijau

  while(!client.connect("ESP32", "euryan", "apaajalah")){
    delay(500);
  }
  rgb(0,0,1); // Biru

  client.subscribe("euryan/" + SerialNumber + "/lampu1", 1);
  client.subscribe("euryan/" + SerialNumber + "/lampu2", 1);
  client.subscribe("euryan/" + SerialNumber + "/lampu3", 1);
}

void sensordht (){
  TempAndHumidity  data1 = dhtSensor1.getTempAndHumidity(); 
  TempAndHumidity  data2 = dhtSensor2.getTempAndHumidity();
  TempAndHumidity  data3 = dhtSensor3.getTempAndHumidity(); 

  Serial.print("Suhu 1 :");
  Serial.print(String(data1.temperature, 1));
  Serial.println(" C");

  Serial.print("Suhu 2 :");
  Serial.print(String(data2.temperature, 1));
  Serial.println(" C");

  Serial.print("Suhu 3 :");
  Serial.print(String(data3.temperature, 1));
  Serial.println(" C");

  delay(1000);
}

void publish(){
    TempAndHumidity  data1 = dhtSensor1.getTempAndHumidity(); 
    TempAndHumidity  data2 = dhtSensor2.getTempAndHumidity(); 
    TempAndHumidity  data3 = dhtSensor3.getTempAndHumidity();  

    client.publish("euryan/" + SerialNumber + "/suhuA", String(data1.temperature).c_str(), false, 1);
    client.publish("euryan/" + SerialNumber + "/suhuB", String(data2.temperature).c_str(), false, 1);
    client.publish("euryan/" + SerialNumber + "/suhuC", String(data3.temperature).c_str(), false, 1);
    client.publish("euryan/" + SerialNumber + "/kelembabanA", String(data1.humidity).c_str(), false, 1);
    client.publish("euryan/" + SerialNumber + "/kelembabanB", String(data2.humidity).c_str(), false, 1);
    client.publish("euryan/" + SerialNumber + "/kelembabanC", String(data3.humidity).c_str(), false, 1);
}

void subscribe(String &topic, String &data){
  if(topic == "euryan/" + SerialNumber + "/lampu1"){
    if(data == "nyala"){
      digitalWrite(lampu1, HIGH);
    } 
    if (data == "mati"){
      digitalWrite(lampu1, LOW);
    }
  }

  if(topic == "euryan/" + SerialNumber + "/lampu2"){
    if(data == "nyala"){
      digitalWrite(lampu2, HIGH);
    } 
    if (data == "mati"){
      digitalWrite(lampu2, LOW);
    }
  }

  if(topic == "euryan/" + SerialNumber + "/lampu3"){
    if(data == "nyala"){
      digitalWrite(lampu3, HIGH);
    } 
    if (data == "mati"){
      digitalWrite(lampu3, LOW);
    }
  }
}
