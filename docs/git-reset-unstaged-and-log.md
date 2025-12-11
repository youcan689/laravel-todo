# Git reset 與目前工作樹狀態說明

## 終端片段說明
- `git reset a0ef3dac47eb6dc581059ae6c3fb41bfbe79b371`  
  - 把目前 `HEAD` 移動到指定 commit（通常為 `--mixed` 預設），會：  
    - 更新 `HEAD` 指向該 commit。  
    - 重設暫存區（index）到該 commit 狀態。  
    - 不改動工作樹檔案（所以仍保留變更）。
- `Unstaged changes after reset:`  
  - 代表 reset 後有檔案與目標 commit 不同，但尚未加入暫存。  
  - 列出的檔案：`artisan`、`routes-web.md`。

## 目前檔案差異含意
- `artisan`：Laravel CLI 入口（PHP 腳本）。通常不會手動修改；若出現在 unstaged，需確認是否誤改或因版本差異。
- `routes-web.md`：記錄 `routes/web.php` 說明的文件，可能是先前撰寫的講義。

## 查看線圖（log）建議指令
- 簡易圖：`git log --oneline --graph --decorate -n 20`
- 含分支/標籤：`git log --oneline --graph --decorate --all -n 20`
- 查看檔案差異：`git diff artisan`、`git diff routes-web.md`
- 查看工作樹狀態：`git status`

## 後續怎麼做
- 若這兩個變更是需要保留：`git add artisan routes-web.md` 後 commit。
- 若不需要：`git checkout -- artisan routes-web.md`（謹慎！會捨棄工作樹修改）。
- 若只想暫存再決定：`git stash`（可用 `git stash pop` 還原）。

## 延伸思考
- 在重設前可用 `git stash push -m "note"` 先暫存修改，避免遺失。  
- 若要比較 reset 前後差異，可用 `git reflog` 找回先前 `HEAD`，再 `git diff HEAD@{1}..HEAD`。  
- 對於跨人協作，建議 reset 前先確認是否有人在同一分支上工作，必要時改用 `git revert`。  










