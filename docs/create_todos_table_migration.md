# `database/migrations/2025_12_07_053156_create_todos_table.php`

## 這支 Migration 做什麼
- 建立 `todos` 資料表，用來儲存待辦事項。
- 透過 `Schema::create` 定義欄位與限制，在 `php artisan migrate` 時套用。
- 提供 `down()` 來在回滾時刪除這張表（`php artisan migrate:rollback`）。

## 欄位與約束
- `id()`：主鍵、bigint、自動遞增。
- `title`：字串型態，標題。
- `description`：文字型態，詳細描述。
- `completed`：布林值，預設 `false`，代表待辦是否完成。
- `user_id`：外鍵，指向 `users.id`，用 `constrained('users')` 自動建立索引與外鍵約束。
- `timestamps()`：`created_at` 與 `updated_at`。

## 執行流程
- `up()`：建立表格與欄位。當你在終端機執行 `php artisan migrate` 時會被呼叫。
- `down()`：刪除表格。用於 `php artisan migrate:rollback` 或 `migrate:refresh`。

## 注意事項與常見延伸
- 若想允許 `description` 可空，改用 `$table->text('description')->nullable();`。
- 若刪除使用者時希望連動刪除待辦，可加入 `->cascadeOnDelete()`：  
  `$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();`
- 需要索引可加 `$table->index('completed');` 以加快查詢未完成/已完成清單。

## 相關指令
- 建立表：`php artisan migrate`
- 回滾一步：`php artisan migrate:rollback`
- 重跑全部：`php artisan migrate:refresh`

## 延伸思考
- 欄位設計：是否需要 `due_date`、`priority`、`tags` 以支援排序與篩選？
- 權限與多租戶：`user_id` 是最基本的歸屬，若要支援團隊或組織，可增加 `team_id` 或 `workspace_id`。
- 資料完整性：考慮在應用層（Model）加入狀態轉換檢查，例如完成後鎖定部分欄位。











