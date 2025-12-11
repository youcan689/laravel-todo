# Laravel Todo 開發下一步指引

## 立即修正與基礎穩固
- 補齊匯入：在 `TodoController` 加上 `use Illuminate\Support\Facades\Auth;`，避免未定義錯誤。
- 對齊欄位：表單欄位與資料表欄位一致化（`title`/`description`/`completed`），更新驗證規則與視圖表單名稱。
- 調整模型關聯與批量保護：`Todo` 應 `belongsTo(User::class)`，`User` 應 `hasMany(Todo::class)`；在 `Todo` 設定 `$fillable = ['title','description','completed']`（或改用 `$guarded`）。
- 補實 CRUD：實作 `show/edit/update/destroy`，並在查詢時限定目前使用者範圍。

## 功能迭代方向
- 狀態與排序：支援完成/未完成切換、依建立或截止日期排序。
- 搜尋與篩選：標題/描述關鍵字搜尋，完成狀態或標籤篩選。
- 標籤與分組：多對多標籤，或以專案/清單分組。
- 截止/提醒：新增 `due_date`、逾期提示，未來可接推播或 email。
- 批次操作：批量勾選完成/刪除，提升清單管理效率。

## 體驗與前端
- 版型：使用 Blade + Tailwind 提升 UI；如需重構前端，可考慮 Astro（混合靜態 + 客製互動區塊）搭配 API。
- 可用性：內嵌表單驗證回饋、完成狀態的即時切換（AJAX/Fetch），加上空狀態與 loading/錯誤提示。
- 無障礙：合理的 aria-label、焦點管理、鍵盤操作友好。

## 安全與授權
- Policy：建立 `TodoPolicy`，在 CRUD 入口檢查只能操作自己的 todo。
- 請求驗證：以 FormRequest（`StoreTodoRequest`、`UpdateTodoRequest`）集中驗證與授權。
- 防批量寫入：限制可寫欄位；防止跨使用者操作時的 ID 置換。

## 測試建議
- Feature tests：新增/列表/更新/刪除應僅作用於自己資料，未登入應被導向登入。
- Validation tests：必填、長度、布林欄位、due_date（若新增）。
- Policy tests：驗證他人資料應被拒絕。

## 部署與維運
- 環境：區分本機/測試/正式環境設定，環境變數妥善管理。
- 資料庫遷移：持續以 migration 管理 schema，搭配 seeders/factories 建立測試資料。
- CI：加入自動測試（PHPUnit）與靜態分析/格式檢查。

## 思考補充
- 架構演進：若未來前端要更互動，可保持 Laravel 提供 API，前端改以 Astro + Tailwind 做 SPA/MPA 混合；先定義穩定的 REST API 介面。
- 擴充性：考慮事件/觀察者（如完成時觸發通知）、任務佇列（大量通知或排程提醒）。
- 資料一致性：對於狀態修改，可考慮樂觀鎖或版本號避免覆寫（後期需求）。








