import re

files = [
    r"d:\Project\Kerja Praktik\backend\app\Http\Controllers\Api\Admin\UserController.php",
    r"d:\Project\Kerja Praktik\backend\app\Http\Controllers\Api\Admin\JenisPerizinanController.php"
]

for f in files:
    with open(f, 'r', encoding='utf-8') as file:
        content = file.read()
    
    # Replace catch (\Throwable $e) in destroy method with QueryException check
    # We will just replace it globally where it says "Gagal menghapus"
    
    new_content = content.replace(
        "} catch (\\Throwable $e) {\n            DB::rollBack();\n\n            return response()->json([\n                'success' => false,\n                'message' => 'Gagal menghapus",
        "} catch (\\Illuminate\\Database\\QueryException $e) {\n            DB::rollBack();\n            if ($e->getCode() === '23000') {\n                return response()->json([\n                    'success' => false,\n                    'message' => 'Gagal menghapus. Data ini sedang digunakan oleh data lain (Foreign Key Constraint).',\n                ], 400);\n            }\n            return response()->json([\n                'success' => false,\n                'message' => 'Gagal menghapus",
    )
    
    with open(f, 'w', encoding='utf-8') as file:
        file.write(new_content)
    
    print(f"Fixed {f}")
