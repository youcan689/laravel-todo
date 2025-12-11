# Laravel Todo 測試指南（怎樣確認沒寫錯）

## 快速檢查（手動）
- 路由/頁面：`/todos` 是否需登入，未登入應被導向登入頁。
- 新增待辦：填寫表單（title/description），提交後應回到列表並看見新項目，`user_id` 應屬於自己。
- 驗證行為：缺 title 或長度超標應顯示錯誤訊息且不寫入 DB。
- 完成狀態/編輯/刪除：切換完成、更新文字、刪除後，列表狀態應正確變化且不影響他人資料。

## 自動化測試建議
- 使用 `php artisan test`（等同 `vendor/bin/phpunit`）。先準備測試 DB（建議 sqlite :memory: 或 `database/database.sqlite`），並在 `.env.testing` 設定。
- Feature tests 重點：
  - 未登入訪問 `/todos` 應被 302 導向登入。
  - 登入用戶可看到自己的 todos，不可看到他人。
  - POST `/todos` 需通過驗證（必填/長度），成功後資料寫入並綁定登入用戶。
  - PATCH/DELETE 只能作用於自己的 todo，否則 403。
- Validation tests：對 `title`/`description`/`completed`/`due_date`（如有）做必填、型別、長度、布林檢查。
- Policy tests：`TodoPolicy` 限制跨使用者操作。

## 最小實作範例（Feature Test 大綱）
- 建立用戶 A/B，各自建立 todo。
- 驗證 A 看列表只含自己的 todo。
- A 建立新 todo，確認 DB 有該筆且 `user_id` = A。
- A 嘗試刪除 B 的 todo，應 403/未刪除。
- 驗證 POST 不合法輸入時回傳 302 並含錯誤訊息，DB 無新增。

## 常見問題排查
- `Auth` 未匯入：確保 `use Illuminate\Support\Facades\Auth;`。
- Mass assignment：在 `Todo` 設定 `$fillable` 或使用 `$guarded = []`。
- 欄位名稱不符：表單欄位需對應 migration 欄位（`title/description/completed`）。
- 測試 DB：確保 `php artisan migrate --env=testing` 或使用 in-memory sqlite；避免用開發 DB 造成污染。








