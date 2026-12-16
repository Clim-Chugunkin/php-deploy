<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Watch;
use App\Models\Type;
use App\Models\FeaturedWatch;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CatalogController extends Controller
{
    public function createForm(){
        $types = Type::all();
        return view('admin.create',compact('types'));
    }

    public function mainAdminPage(){
        $watches = Watch::all();
        return view('admin.index',compact('watches'));
    }

    public function addWatch(Request $request, ?Watch $watch = null){

        //Validation 

        $validationRules = ['model'=>'required|string|max:255',
                            'price'=>'required|numeric|min:0',
                            'stock'=>'required|numeric|min:0',
                            'brand'=>'required|string|max:100',
                            'type_id'=>'nullable|exists:types,id',
                            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
                            'specs' => 'nullable|array'
                        ];

        $validated = $request->validate($validationRules) ; 

        
        $formattedSpecs = [];

        if (!empty($validated['specs'])) {
            foreach ($validated['specs'] as $spec) {
                $key = trim($spec['key']);
                $value = trim($spec['value']);
                
                // Игнорируем пустые пары, чтобы не засорять базу данных
                if ($key !== '' && $value !== '') {
                    $formattedSpecs[$key] = $value;
                }
            }
        }

        // 3. Обработка картинки (как в предыдущем шаге)
            if ($request->hasFile('image')) {
                //удаляем старую картинку
                if($watch && $watch->image && Storage::disk('public')->exists($watch->image)){
                    Storage::disk('public')->delete($watch->image);
                }
                $validated['image'] = $request->file('image')->store('watches', 'public');
            }

            // 4. Добавляем отформатированные specs обратно в массив для базы данных
            $validated['specs'] = $formattedSpecs;
            // 5. Сохраняем в базу
            if($watch){
                $watch->update($validated);    
            }else{
                Watch::create($validated);
            }

            return redirect()
            ->route('createForm') 
            ->with('success', 'Товар успешно добавлен!'); 
    }

    public function catalog(){
        $watches = Watch::all();

        return view('admin.catalog',compact('watches'));
    }

    public function destroy(Watch $watch){
        //если у товара была картинка, удаляем её с диска
        
    if ($watch->image && Storage::disk('public')->exists($watch->image)) {
        Storage::disk('public')->delete($watch->image);
    }


    // 2. Удаляем сам товар из базы данных
    $watch->delete();
    return redirect()
        ->route('mainAdminPage');
    }

    public function destroyType(Type $type){
        //если у товара была картинка, удаляем её с диска
        
    if ($type->image && Storage::disk('public')->exists($type->image)) {
        Storage::disk('public')->delete($type->image);
    }


    // 2. Удаляем сам товар из базы данных
    $type->delete();
    return redirect()
        ->route('getAllTypes');
    }



    public function change(Watch $watch){
        $types = Type::all();
        return view('admin.create', compact('watch','types'));
    }

    public function changeType(Type $type){
        return view('admin.create-type', compact('type'));
    }

    public function changePut(Watch $watch){
        return redirect()
            ->route('catalog');
    }

    public function createFormType(){
        return view('admin.create-type');
    }

    public function addType(Request $request, ?Type $type = null){
        $validationRules = ['type'=>'required|string|max:255',
                            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
                        ];

        $validated = $request->validate($validationRules) ;

        if ($request->hasFile('image')) {
            //удаляем старую картинку
            if($type && $type->image && Storage::disk('public')->exists($type->image)){
                Storage::disk('public')->delete($type->image);
            }
            $validated['image'] = $request->file('image')->store('watches', 'public');
        }
        $validated['slug'] = Str::slug($validated['type'], '-', 'ru');

        // 5. Сохраняем в базу
        if($type){
            $type->update($validated);    
        }else{
            Type::create($validated);
        }

        return redirect()
            ->route('getAllTypes');

    }

    public function getAllTypes(){
        $types = Type::all();
        return view('admin.types',compact('types'));
    }

    public function toggleFeatured(Request $request)
    {
        $watchId = $request->input('watch_id');
        
        // 1. Ищем, есть ли уже эти часы в популярных
        $featured = FeaturedWatch::where('watch_id', $watchId)->first();

        if ($featured) {
            // Если есть — удаляем из популярных
            $featured->delete();
            return response()->json(['status' => 'removed', 'message' => 'Удалено из популярных']);
        } else {
            // Если нет — добавляем
            FeaturedWatch::create(['watch_id' => $watchId]);
            return response()->json(['status' => 'added', 'message' => 'Добавлено в популярные']);
        }
    }


}
