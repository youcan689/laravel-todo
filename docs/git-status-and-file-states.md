# Git 狀態與檔案型態講義（含考卷比喻）

## 核心定位（專業術語對照）
- Working directory：本機工作區，實際檔案放這裡。
- Staging area / Index：暫存區，記錄下一次要提交的快照。
- HEAD：目前分支的最新提交（教務處已存檔版本）。
- Remote（例如 origin）：遠端倉庫（學校雲端檔案庫）。

## 狀態對照與考卷場景
- Untracked（未追蹤）：工作區有新檔，Git 還沒納入版控。像「還沒領到考卷的草稿紙」。
- Modified / unstaged（已修改未暫存）：檔案被改過但還沒放入暫存區。像「已寫在考卷上，但還沒交給監考老師檢查」。
- Staged（已暫存）：變更已加入暫存區，等待提交。像「考卷已放到交卷籃，等老師收走」。
- Committed（已提交）：變更寫入提交，HEAD 前進。像「教務處已蓋章存檔的正式考卷」。
- Clean（乾淨）：工作區與暫存區皆與 HEAD 相同。像「桌上沒有額外草稿或未收卷」。
- Unmerged / conflicted（有衝突）：合併或 rebase 時，同一段落雙方不同，需要人工決定。像「兩份考卷答案重疊，老師要求你圈出正解」。
- Deleted（已刪除）：檔案被移除；若未暫存則仍是 unstaged，暫存後才會進入提交。像「撕掉的題目，需告訴老師確定要交出去」。
- Renamed（重新命名）：Git 依內容相似度判斷改名，通常在暫存後顯示。像「把考卷換了新封面但內容同一份」。
- Ignored（被忽略）：匹配 `.gitignore` 的檔案，不出現在 `git status`。像「規定不用交的草稿紙」。

## 常用指令對應
- 查看狀態：`git status -sb`（精簡模式），`git status --ignored`（含被忽略檔）。
- 暫存/取消暫存：`git add <path>`，`git restore --staged <path>`。
- 丟棄工作區變更：`git restore <path>`（小心不可逆）。
- 檢視差異：`git diff`（工作區 vs 暫存），`git diff --staged`（暫存 vs HEAD）。
- 刪除/改名：`git rm <path>`，`git mv <old> <new>`。
- 清理未追蹤：`git clean -fd`（危險，建議加 `-n` 先預覽）。

## 小考卷流程速懂
1) 先在考卷（工作區）作答；2) 覺得 OK 放到交卷籃（`git add` 暫存）；3) 監考老師收卷並蓋章（`git commit`）。若要改答案，從交卷籃拿回來（`git restore --staged`），或重新作答再交。

## 常見誤解與提醒
- 只改工作區不 `git add`，提交不會包含這些變更。
- 改檔名又改內容時，暫存後 Git 才會辨識 rename；相似度不足會視為刪除+新增。
- `.gitignore` 只影響「未追蹤」檔；已被追蹤的檔案需 `git rm --cached` 才能停止追蹤。
- 衝突標記如 `<<<<<<<`/`=======`/`>>>>>>>` 要手動整理後再 `git add`。

## 反思與延伸
- 精準暫存：用 `git add -p`（或 `git add -i`）只挑選段落，保持提交原子性，未來追溯更容易。
- 提交訊息：遵守「做了什麼 + 為什麼」，方便日後 blame 或定位變更。
- 團隊流程：定期 `git status` 與 `git diff`，在 pull/merge 前確保工作區乾淨，減少衝突面。
- 安全操作：對清理指令（如 `git clean -fd`、`git reset --hard`）先用 `-n` 預覽，或備份後執行。














