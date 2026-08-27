<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Space; // استدعاء الموديل في الأعلى


class SpaceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // جلب جميع المساحات المتاحة من قاعدة البيانات
        $spaces = Space::where('is_available', true)->get();

        // تمرير البيانات إلى صفحة العرض التي سننشئها بعد قليل
        return view('spaces.index', compact('spaces'));
    }


    /**
 * عرض صفحة إضافة مكتب جديد للمدير
 */
public function create()
{
    return view('admin.spaces.create');
}

/**
 * استقبال بيانات المكتب الجديد وحفظها
 */
public function store(Request $request)
{
    // التحقق الصارم من صحة مدخلات المدير
    $request->validate([
        'name' => 'required|string|max:255',
        'type' => 'required|string|in:meeting_room,private_desk,hot_desk',
        'price_per_hour' => 'required|numeric|min:0',
        'capacity' => 'required|integer|min:1',
    ]);

    // حفظ المكتب الجديد تلقائياً في جدول spaces
    Space::create($request->all());

        // إعادة توجيه لصفحة تصفح المكاتب مع رسالة النجاح المترجمة تلقائياً
        return redirect()->route('spaces.index')->with('success', __('Space Added Success Message'));

}

/**
 * عرض جدول التحكم الشامل بكافة المكاتب للمدير
 */
public function adminIndex()
{
    $spaces = Space::orderBy('id', 'desc')->get();
    return view('admin.spaces.index', compact('spaces'));
}

/**
 * عرض صفحة تعديل بيانات مكتب محدد
 */
public function edit($id)
{
    $space = Space::findOrFail($id);
    return view('admin.spaces.edit', compact('space'));
}

/**
 * استقبال البيانات المحدثة وحفظها
 */
public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'type' => 'required|string|in:meeting_room,private_desk,hot_desk',
        'price_per_hour' => 'required|numeric|min:0',
        'capacity' => 'required|integer|min:1',
    ]);

    $space = Space::findOrFail($id);
    $space->update($request->all());

    return redirect()->route('admin.spaces.index')->with('success', __('Space Updated Successfully'));
}

/**
 * حذف مكتب نهائياً من قاعدة البيانات
 */
public function destroy($id)
{
    $space = Space::findOrFail($id);
    $space->delete();

    return redirect()->route('admin.spaces.index')->with('success', __('Space Deleted Successfully'));
}

    
}
