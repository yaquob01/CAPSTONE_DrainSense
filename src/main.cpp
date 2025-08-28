#include <Arduino.h>

#define LED_BUILTIN 2
#define SENSOR  27

long currentMillis = 0;
long previousMillis = 0;
int interval = 1000;
volatile byte pulseCount;
byte pulse1Sec = 0;
float flowRate;
unsigned int flowMilliLitres;

float normalFlowMin = 15000;   // slow water flow threshold
float normalFlowMax = 30000;   // high water flow threshold
float calibrationFactor = 4.5;

void IRAM_ATTR pulseCounter() {
  pulseCount++;
}

void setup() {
  Serial.begin(115200);
  pinMode(LED_BUILTIN, OUTPUT);
  pinMode(SENSOR, INPUT_PULLUP);

  pulseCount = 0;
  flowRate = 0.0;
  flowMilliLitres = 0;
  previousMillis = 0;

  attachInterrupt(digitalPinToInterrupt(SENSOR), pulseCounter, FALLING);
}

void loop() {
  currentMillis = millis();
  if (currentMillis - previousMillis > interval) {
    pulse1Sec = pulseCount;
    pulseCount = 0;

    if (pulse1Sec == 0) {
      flowRate = 0;
      flowMilliLitres = 0;
      Serial.println("No water detected");
      digitalWrite(LED_BUILTIN, LOW);
    } else {
      flowRate = ((1000.0 / (millis() - previousMillis)) * pulse1Sec) / calibrationFactor;
      flowMilliLitres = (flowRate / 60) * 1000;

      Serial.print("Flow rate: ");
      Serial.print(int(flowRate));
      Serial.print(" L/min\t");

      Serial.print("Water detected: ");
      Serial.print(flowMilliLitres);
      Serial.println(" mL");

      if (flowRate < normalFlowMin) {
        Serial.println("ALERT: Slow water flow detected!");
        digitalWrite(LED_BUILTIN, HIGH);
      } 
      else if (flowRate > normalFlowMax) {
        Serial.println("ALERT: High water flow detected!");
        digitalWrite(LED_BUILTIN, HIGH);
      } 
      else {
        digitalWrite(LED_BUILTIN, LOW);
      }
    }

    previousMillis = millis();
  }
}
