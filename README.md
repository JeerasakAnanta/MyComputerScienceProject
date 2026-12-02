# My Computer Science Project

A portfolio of coursework and contest projects built during a Computer Science degree at RMUTL Nan (2022 - present). Each top-level folder contains the work for one subject or contest, written in a different language or tool.

## Projects

| Subject | Title | Type | Language / Tools | Semester |
| --- | --- | --- | --- | --- |
| CBSCCS301 Computer Programming | [Warehouse Management System](./CBSCCS301%20Computer%20Programming/) | Console | C++ | 1/2022 |
| BBAIS922 Computer Programming for Business | [Tic Tac Toe (XO) game](./BBAIS922%20Computer%20Programming%20for%20Business/) | GUI | Python 3 (tkinter) | 1/2022 |
| BSCCS302 Object Oriented Programming | [ATM interface](./BSCCS302%20Object%20Oriented%20Programming/) | GUI | Java SE (Swing, NetBeans) | 2/2022 |
| National Software Contest 25 (NSC 2023) | [Shake at Nan game](./NSC%202023%20Game/) | 3D game | C#, Unity | 2/2022 |
| BSCCS201 Human-Computer Interaction | [little_frog_Adventure](./BSCCS201%20Human-Computer%20Interaction/) | 2D game | Construct 2 | 1/2023 |
| BSCCS201 Human-Computer Interaction | [Airplane-Adventures](./BSCCS201%20Human-Computer%20Interaction/) | 3D game | C#, Unity | 1/2023 |
| BSCCS205 Image Processing | [Image detection on the web](./BSCCS205%20Image%20Processing/) | Web app | Python, Flask, YOLOv8 (Ultralytics), OpenCV | 2/2023 |
| BSCCS507 Internet of Things | [Soil moisture sensor](./BSCCS507-Internet%20of%20Things%20IoT/) | Embedded | Arduino (C++), DHT22, I2C LCD | 2/2023 |
| BSCCS303 Web Programming | [WordSimilarity](./BSCCS303%20Web%20Programming/WordSimilarity/) and a [PHP site](./BSCCS303%20Web%20Programming/php/) | Web | React, Vite, MUI, Axios; PHP | 2/2023 |

## Repository structure

```
.
├── BBAIS922 Computer Programming for Business/   # tkinter XO game + report (PDF)
├── BSCCS201 Human-Computer Interaction/          # Construct 2 and Unity games
├── BSCCS205 Image Processing/                    # Flask + YOLOv8 detection web app
├── BSCCS302 Object Oriented Programming/         # Java Swing ATM project, screenshots, report
├── BSCCS303 Web Programming/                     # WordSimilarity (React/Vite) and PHP site
├── BSCCS507-Internet of Things IoT/              # Arduino soil moisture sketch
├── CBSCCS301 Computer Programming/               # C++ warehouse management system
└── NSC 2023 Game/                                # Unity game build and screenshots
```

## Running selected projects

Each project is self-contained; run it from its own folder.

**Tic Tac Toe (Python)**

```bash
cd "BBAIS922 Computer Programming for Business/mint project Xo"
python miniProjectXO.py
```

**Image detection web app (Flask + YOLOv8)**

```bash
cd "BSCCS205 Image Processing/image detection (on web)with yolov8"
pip install flask ultralytics opencv-python
python main.py
```

The app loads the model weights from `best.pt`, accepts an uploaded image, and returns it with detected bounding boxes drawn. It listens on port 80 (see `main.py`).

**WordSimilarity (React + Vite)**

```bash
cd "BSCCS303 Web Programming/WordSimilarity"
npm install
npm run dev
```

The front end sends requests with Axios to a word-similarity API (models offered in the UI: Thwiki and Twitter). TODO: document the backend API it expects.

**Warehouse Management System (C++)**

Compile `CBSCCS301 Computer Programming/wms/WarehouseManagementSystem.cpp` with a C++ compiler; the project keeps its data in CSV files in the same folder. TODO: add exact build instructions.

**Other projects**

The Java ATM project (`ATM_Project.zip`, opened with NetBeans), the Unity games, the Construct 2 game and the Arduino sketch (`SoilMoistureSensor.ino`) are opened with their respective tools (NetBeans, Unity, Construct 2, Arduino IDE).
