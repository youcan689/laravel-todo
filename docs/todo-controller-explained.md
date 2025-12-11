# TodoController 代碼講解與設計理由

## 背景
專案是一個 Laravel 待辦清單。`TodoController` 提供 RESTful 入口，依賴登入使用者的資料。`todos` 表由 migration 建立，欄位包含 `title`、`description`、`completed`、`user_id`、`timestamps`。

## 程式碼逐段解說
- `index()`：`Auth::user()->todos` 取得目前登入者的所有待辦，並以 `compact('todos')` 傳給 `todos.index` 視圖。
- `store(Request $request)`：
  - `$request->validate(['task' => 'required|string|max:255']);` 驗證表單欄位 `task` 必填、字串且長度不超過 255。
  - `Auth::user()->todos()->create($request->all());` 透過目前登入者的 todos 關聯建立紀錄，確保 `user_id` 綁定到發起請求的使用者。
  - `return redirect()->route('todos.index');` 儲存後導回清單頁。
- 其餘 CRUD 方法目前為空殼，待補完整邏輯（show/edit/update/destroy）。

## 為何這樣寫
- **RESTful 資源控制器**：方法簽名符合 Laravel 的資源路由慣例，方便未來用 `Route::resource` 快速繫結。
- **使用者範疇安全**：透過 `Auth::user()->todos()` 建立/查詢，避免跨使用者存取或誤寫入他人資料。
- **驗證在入口**：`$request->validate` 於控制器層早期阻擋不合法輸入，避免髒資料進入模型。
- **快速建模**：`create($request->all())` 簡化寫法，配合填充保護（需在 Model 設定 `$fillable` 或 `$guarded`）控制可批量寫入欄位。

## 延伸思考與改進建議
- 匯入遺漏：`Auth` 未 `use Illuminate\Support\Facades\Auth;`，目前會觸發未定義類別錯誤，需補上。
- 欄位對應：`validate` 使用 `task`，但 migration 欄位是 `title`/`description`。需對齊表單欄位與資料表，或調整驗證規則。
- 模型批量指定：在 `Todo` 模型加入 `$fillable = ['title','description','completed'];`（或相應欄位），避免 mass assignment 例外。
- 關聯設計：`Todo` 應 `belongsTo(User::class)`，而非 `hasMany` 自己；`User` 模型則 `hasMany(Todo::class)`。修正後 `Auth::user()->todos()` 才能正常運作。
- 資料完整性：`completed` 可預設為 `false`，表單可選填；若允許簡化輸入，可只填 `title`，`description` 設為 nullable。
- 授權/政策：未來可加入 Policy（如 `TodoPolicy`）限制只能操作自己的待辦，並在控制器中呼叫 `authorize`。

## 相關知識點
- **資源路由**：`Route::resource('todos', TodoController::class);` 會自動註冊七個路由對應控制器方法。
- **表單請求物件**：可用自訂 FormRequest（例如 `StoreTodoRequest`）集中驗證與授權，控制器更精簡。
- **Eloquent 關聯預載**：列表可用 `with` 預載關聯，減少 N+1，但本例僅涉及單層關聯，負擔不大。

## 後續可採取的步驟
- 補上 `Auth` 匯入、修正模型關聯與 `$fillable`。
- 對齊表單欄位與資料表欄位，並補齊 `show/edit/update/destroy` 邏輯。
- 規劃授權與測試（Feature 測試涵蓋新增/列表/權限）。









