# routes/web.php 用途說明

- 用來定義瀏覽器端的路由：哪些 URL 會回應、要執行哪段程式（控制器或閉包）。
- 這裡的路由預設套用 `web` middleware：支援 session、CSRF、防竄改 cookie 等，適合一般頁面或表單。
- 範例：`Route::get('/', ...)` 讓 `/` 回傳 `welcome` 視圖，作為首頁。
- API 路由建議放在 `routes/api.php`，會使用無狀態的 `api` middleware，通常搭配 token 驗證。
- `RouteServiceProvider` 會自動載入 `routes/web.php`，不需要手動 `include`。

