<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Student;
use Illuminate\Http\Request;

class QueryController extends Controller
{
    /**
     * Query 1: Tìm tất cả sản phẩm có giá > 100000
     */
    public function expensiveProducts()
    {
        $products = Product::with('category')
            ->where('price', '>', 100000)
            ->orderBy('price', 'desc')
            ->get();
            
        return view('queries.expensive-products', compact('products'));
    }

    /**
     * Query 2: Đếm số sản phẩm mỗi danh mục (withCount)
     */
    public function categoriesWithProductCount()
    {
        $categories = Category::withCount('products')
            ->orderBy('products_count', 'desc')
            ->get();
            
        return view('queries.categories-count', compact('categories'));
    }

    /**
     * Query 3: Lấy danh sách sinh viên kèm số lượng môn học đã đăng ký
     */
    public function studentsWithCourseCount()
    {
        $students = Student::withCount('courses')
            ->orderBy('courses_count', 'desc')
            ->get();
            
        return view('queries.students-courses', compact('students'));
    }

    /**
     * Dashboard showing all query results
     */
    public function dashboard()
    {
        // Query 1: Expensive products
        $expensiveProducts = Product::with('category')
            ->where('price', '>', 100000)
            ->count();

        // Query 2: Categories with product count
        $categoriesWithCount = Category::withCount('products')
            ->orderBy('products_count', 'desc')
            ->get();

        // Query 3: Students with course count
        $studentsWithCount = Student::withCount('courses')
            ->orderBy('courses_count', 'desc')
            ->get();

        return view('queries.dashboard', compact(
            'expensiveProducts', 
            'categoriesWithCount', 
            'studentsWithCount'
        ));
    }
}
