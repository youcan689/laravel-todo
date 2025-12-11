# routes/web.php 用途說明

- 用來定義瀏覽器端的路由：哪些 URL 會回應、要執行哪段程式（控制器或閉包）。
- 這裡的路由預設套用 `web` middleware：支援 session、CSRF、防竄改 cookie 等，適合一般頁面或表單。
- 範例：`Route::get('/', ...)` 讓 `/` 回傳 `welcome` 視圖，作為首頁。
- API 路由建議放在 `routes/api.php`，會使用無狀態的 `api` middleware，通常搭配 token 驗證。
- `RouteServiceProvider` 會自動載入 `routes/web.php`，不需要手動 `include`。

## 常見寫法與觀念

- 路由參數：`Route::get('/user/{id}', fn($id) => 'User '.$id);`
- 命名路由：`Route::get('/about', ...)->name('about');` 可在 Blade 用 `route('about')` 生成 URL。
- 路由組與前綴：
  ```php
  Route::middleware('auth')->prefix('dashboard')->group(function () {
      Route::get('/', [HomeController::class, 'index']);
  });
  ```
- 控制器路由：`Route::get('/posts', [PostController::class, 'index']);`
- 資源路由：`Route::resource('posts', PostController::class);` 自動產生 CRUD 路由。
- CSRF 保護：POST/PUT/PATCH/DELETE 要在表單加入 `@csrf`；web middleware 會自動驗證。
- 排序注意：較特定的路由寫在較前面，避免被通配符攔截。
- 快取：部署時可用 `php artisan route:cache` 提升效能；修改路由後要重新執行或 `php artisan route:clear`。

