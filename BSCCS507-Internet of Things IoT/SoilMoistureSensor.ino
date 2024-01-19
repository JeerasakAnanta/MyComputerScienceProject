// code by jeerasak anant CS RMUTL NAN

// include  Lib LDC
#include <LiquidCrystal_I2C.h>
LiquidCrystal_I2C lcd(0x27, 16, 2);

// include  Lib  DHT22
#include "DHT.h"
#define DHTPIN 13
#define DHTTYPE DHT22
DHT dht(DHTPIN, DHTTYPE);

#define LED1 3
#define LED2 4
#define LED3 5
#define LED4 6
#define pump 11

int analogPin = 3;    //ประกาศตัวแปร ให้ analogPin แทนขา analog ขาที่5
int sensorValue = 0;  // ค่าของการรับค่าที่มาจาก

//  input t  ,h
//  t  temp
//  h humid

void displayLCD(float t, float h) {
  lcd.clear();
  lcd.setCursor(0, 0);
  lcd.print("T = ");
  lcd.setCursor(4, 0);
  lcd.print(t);
  lcd.print("\xDF"
            "C");
  lcd.setCursor(0, 1);
  lcd.print("H = ");
  lcd.setCursor(4, 1);
  lcd.print(h);
  lcd.print("%");

  lcd.setCursor(11, 1);
  lcd.print("S=");
  lcd.print(sensorValue);
}

/*  display data  output Serial Mointer
  /*  input temp  ,humid
  /*  t  temp
  /*  h humid
*/
void displayDataInSerial(float temp, float humid) {
  Serial.print("Tmp = ");
  Serial.print(temp);
  Serial.print("\tHumid = ");
  Serial.println(humid);

  Serial.print("sensorValue = ");  // พิมพ์ข้อมความส่งเข้าคอมพิวเตอร์ "val = "
  Serial.println(sensorValue);     // พิมพ์ค่าของตัวแปร val
}
void openLLED(int a, int b, int c, int d) {
  digitalWrite(LED1, a);
  digitalWrite(LED2, b);
  digitalWrite(LED3, c);
  digitalWrite(LED4, d);
}
// display led
void ledStarter() {

  openLLED(1, 0, 0, 0);
  delay(500);
  openLLED(0, 1, 0, 0);
  delay(500);
  openLLED(0, 0, 1, 0);
  delay(500);
  openLLED(0, 0, 0, 1);
  delay(500);
  openLLED(1, 1, 1, 1);
  delay(250);
  openLLED(0, 0, 0, 0);
  delay(250);
  openLLED(1, 1, 1, 1);
  delay(250);
  openLLED(0, 0, 0, 0);
  delay(250);
}
void setup() {
  // put your setup code here, to run once:
  Serial.begin(9600);
  dht.begin();

  // set lCD
  lcd.init();
  lcd.backlight();
  lcd.home();

  // setup LED
  pinMode(LED1, OUTPUT);
  pinMode(LED2, OUTPUT);
  pinMode(LED3, OUTPUT);
  pinMode(LED4, OUTPUT);
  pinMode(pump, OUTPUT);

  ledStarter();
}

void loop() {
  // put your main code here, to run repeatedly:
  delay(1000);

  // read data from cencer
  float h = dht.readHumidity();
  float t = dht.readTemperature();

  // cheack
  if (isnan(h) || isnan(t)) {
    Serial.println(F("Failed to read from DHT sensor!"));
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print("Failed to read ");
    lcd.setCursor(0, 1);
    lcd.print("from DHT sensor!");
    return;
  }

  displayLCD(t, h);
  displayDataInSerial(t, h);

  //  hot
  if (t >= 27) {
    // openLed 4
    openLLED(0, 0, 0, 1);


  } else if (t >= 24) {
    // openLed 3
    openLLED(0, 0, 1, 0);


  } else if (t >= 20) {
    // openLed 2
    openLLED(0, 1, 0, 0);


  } else {
    // openLed 1
    openLLED(1, 0, 0, 0);
  }

  sensorValue = analogRead(analogPin);              //อ่านค่าสัญญาณ analog ขา5 ที่ต่อกับ Soil Moisture Sensor Module v1
  sensorValue = map(sensorValue, 0, 1023, 100, 0);  // ปรับค่าของ สัญญา
  if (sensorValue > 40) {
    digitalWrite(pump, LOW);  // สั่งให้ LED ที่ Pin11 ดับ
  } else {
    digitalWrite(pump, HIGH);  // สั่งให้ LED ที่ Pin 11 ติดสว่าง
  }

  delay(100);
}
