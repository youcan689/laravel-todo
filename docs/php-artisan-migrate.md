# php artisan migrate 指令講義

## 指令用途
- 執行資料庫遷移檔（`database/migrations`）的 `up()` 方法，建立或修改資料表與索引。
- 透過 `migrations` 資料表記錄已執行的批次，支援重複執行而不重複變更。

## 基本執行流程
1. 載入 `.env` 的資料庫連線設定（`DB_*`）。
2. 確認或建立 `migrations` 表，用來記錄執行過的檔案與批次號。
3. 依檔名排序、略過已記錄的遷移，依序呼叫每個尚未執行檔案的 `up()`。
4. 成功後將檔案與批次寫入 `migrations` 表；失敗會回滾到本次批次開始前的狀態。

## 常用選項
- `--force`：跳過互動確認，用於 production（CI/CD、自動部署）。
- `--path=database/migrations/xxx.php`：只跑指定檔案或目錄的遷移。
- `--database=connection_name`：指定連線（對應 `config/database.php` 中的 key）。
- `--pretend`：只顯示將要執行的 SQL，不真正動資料庫。
- `--step`：將遷移拆成多個批次紀錄，方便細粒度 rollback。

## 相關指令對照
- `php artisan migrate:rollback [--step=N]`：回滾最近批次（或指定步數）。
- `php artisan migrate:fresh`：刪除所有資料表後重跑全部遷移（會清資料，需小心）。
- `php artisan migrate:status`：列出每個遷移檔是否已執行。

## 執行前檢查清單
- `.env` 的 `DB_CONNECTION`/`DB_HOST`/`DB_DATABASE`/`DB_USERNAME`/`DB_PASSWORD` 已設定且可連線。
- 已備份重要資料，尤其在 production 環境。
- 部署流程建議：`php artisan config:cache` 後再執行 `php artisan migrate --force`。

## 思考與延伸
- 遷移檔應保持「可重播」與「向後相容」：欄位改名或類型變更時，先加欄位遷移資料，再移除舊欄位，避免中途部署壞掉線上程式。
- 與 seeder（`php artisan db:seed`）搭配可建立初始資料；本地或 CI 可用 `migrate:fresh --seed` 快速重建環境。
- 大型表結構調整可考慮離線（blue/green）或分批策略，減少鎖表時間。

## 小學生版速懂
- 想像有一張「記錄紙」放在資料庫裡，叫做 `migrations` 表，專門記住「哪些功課寫過」。
- `php artisan migrate` 就像「按照順序把還沒寫的功課寫完」，每寫完一份就打勾記錄起來。
- 如果寫到一半出錯，老師會把這次新寫的功課擦掉（回滾），回到開始前的樣子。
- 線上環境要加 `--force`，表示「我確定要寫」，系統才會幫你動。
- `--pretend` 是先看題目會怎麼寫，不真的落筆。
- 需要撤回最近寫的功課，用 `php artisan migrate:rollback`。

