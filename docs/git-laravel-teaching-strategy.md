# 教國中資訊：Git + Laravel 熟悉策略（教師快速路線）

## 核心理念
- 目標導向：用小專題帶出工具，而非先灌輸指令大全。
- 先可見成果：每節課要能看到「動起來」的畫面或版本變化。
- 反覆迭代：同一專題多輪練習（新功能→版本控制→佈署思維）。
- 安全試錯：用分支、stash、rollback 讓學生敢動手。

## 教材配置（適合 45–50 分鐘課）
- 10 分鐘：示範（老師 Live Coding）。
- 20 分鐘：學生分組操作。
- 10 分鐘：檢討與展示（diff/commit log）。
- 5 分鐘：回顧與小測驗（口頭或線上問答）。

## Git 熟悉路線（循序漸進）
- 第 1 週：快照思維  
  - `git status`、`git add`、`git commit -m`；為何要版本控制。  
  - 練習：改一行文字，提交，觀察 log。
- 第 2 週：回溯與差異  
  - `git diff`、`git checkout -- <file>`、`git reset --hard`（僅講概念，慎用）。  
  - 練習：故意改壞，再用 diff 找到並還原。
- 第 3 週：分支合作  
  - `git branch`、`git switch -c`、`git merge`；衝突演示與解法。  
  - 練習：兩人各做修改，體驗簡單 merge 衝突。
- 第 4 週：遠端與備份  
  - `git remote`、`git push`、`git pull`；基本安全守則（先 pull 再改）。  
  - 練習：每人推到個人 repo（避免多人共用同一主分支）。
- 常用安全姿勢  
  - 改大檔先備份：`git stash` 或複製檔案。  
  - 重大操作前：`git status` + `git log -5 --oneline` 快速確認。

## Laravel 熟悉路線（以 TODO 小專題為軸）
- 先跑起來  
  - `composer install` → `.env` 設定 DB → `php artisan key:generate` → `php artisan serve`。  
  - 成果：瀏覽器看到 Laravel 歡迎頁。
- 資料庫與 Model  
  - `php artisan make:model Todo -m`；講解 migration 欄位。  
  - `php artisan migrate` 套用，讓學生看到資料表。  
  - 延伸：`php artisan tinker` 建一筆資料觀察。
- Routing 與 Controller  
  - `php artisan make:controller TodoController`；用 `Route::resource` 或手寫 GET/POST。  
  - 練習：列表頁 + 新增功能（Blade 簡單表單 + CSRF）。
- View/Blade + Tailwind  
  - 用 CDN 版 Tailwind，少量 utility class，做清單 + 按鈕。  
  - 延伸：完成切換 `completed` 狀態的按鈕。
- 驗證與錯誤處理  
  - `request()->validate([...])`；顯示錯誤訊息。  
  - 讓學生感受表單驗證與 UX。
- 部署概念（輕量）  
  - 說明環境變數、`APP_KEY`、`APP_ENV`、`APP_DEBUG`。  
  - 若時間允許，用 Laravel Sail 或簡單分享本機/內網。

## Git × Laravel 整合練習
- 迭代目標：每完成一小功能就 commit，訊息清楚（例：`feat: add completed toggle`）。  
- 線圖觀察：`git log --oneline --graph --decorate -n 10`，讓學生看到專案演化。  
- 破壞與回溯：故意刪 Blade 段落或改壞 route，再用 `git checkout -- file` 還原。
- 分支實戰：  
  - 主分支：穩定版。  
  - 功能分支：新增「優先度欄位」或「截止日期」後再 merge。

## 每週小測驗示例
- Git：說出讓檔案回到最後一次 commit 的指令；畫出簡易 commit 流程。  
- Laravel：`Route` 到 `Controller` 再到 `View` 的流程；寫出一個 `Route::get` 範例。

## 教學技巧
- 先講故事再講指令：版本控制＝「時間機器」，分支＝「平行宇宙」。  
- 投影 diff：讓學生視覺化看到前後差異。  
- 口頭檢核：讓學生喊出下一步指令，保持參與感。  
- Pair programming：一人操作、一人當導播，輪流切換。

## 自我練習快速菜單（老師備用）
- Git：`status` → `add` → `commit`；`diff`；`log --graph`；`stash`; `switch -c`; `merge`.  
- Laravel：`make:model -m` → `migrate` → `make:controller` → Route → Blade。  
- 常檢查：`.env`、`php artisan config:cache`/`config:clear`、`route:list`、`migrate:fresh --seed`。










