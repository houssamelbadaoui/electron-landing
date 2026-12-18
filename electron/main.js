const { app, BrowserWindow } = require("electron");
require("electron-reload")(__dirname);

function createWindow() {
  const window = new BrowserWindow({
    width: 1400,
    height: 800,
  });

  window.loadFile("index.html");
}

app.whenReady().then(createWindow);
