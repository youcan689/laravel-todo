# npm install 卡住時的快速排查筆記

適用情境：在 Git Bash / Windows 執行 `npm install` 出現長時間旋轉符號或無輸出。

## 先停止，再帶資訊重跑
- `Ctrl + C` 結束當前執行，避免長時間掛起。
- 以詳細模式重跑觀察卡點：`npm install --verbose`。
- 檢查網路/代理：`npm ping`、`npm config get proxy`、`npm config get https-proxy`。

## 常見解法（由簡到繁）
1) 切換/指定註冊源  
   - 官方源（建議先試）：`npm install --registry https://registry.npmjs.org`  
   - 中國大陸較快鏡像：`npm install --registry https://registry.npmmirror.com`

2) 清理快取與鎖檔後重裝  
   - `npm cache verify`（或 `npm cache clean --force`）  
   - 刪除 `node_modules`、`package-lock.json` 後再跑 `npm install`。

3) 減少輸出/重試  
   - `npm install --progress=false --fetch-retries=5 --fetch-retry-factor=2`

4) 轉換終端或環境  
   - 若 Git Bash 卡頓，改用 PowerShell / CMD 重跑。  
   - 關閉即時防毒掃描或將專案目錄加入排除清單。

## 確認版本
- 建議 Node 18+、npm 9+：`node -v`、`npm -v`。版本過舊可升級後重試。

## 快速檢查腳本是否互鎖
- 若 `postinstall` / `prepare` 腳本過久，可用 `npm install --ignore-scripts` 先裝依賴，之後再單獨執行必要腳本。

## 問題仍在？
- 保存 `npm install --verbose` 日誌重點，檢查是否停在特定套件（如下載二進位檔）。可手動預先下載或改為對應平台的替代套件。



