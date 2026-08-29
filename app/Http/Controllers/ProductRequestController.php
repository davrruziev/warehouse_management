<?php
//
//namespace App\Http\Controllers;
//
//use App\Models\Product;
//use App\Models\ProductRequest;
//use Illuminate\Http\RedirectResponse;
//use Illuminate\Http\Request;
//use Illuminate\View\View;
//
//class ProductRequestController extends Controller
//{
//    public function index(Request $request): View
//    {
//        $productRequests = ProductRequest::query()
//            ->with([
//                'product:id,name,code,unit_id',
//                'product.unit:id,name,symbol',
//            ])
//            ->where('user_id', $request->user()->id)
//            ->latest()
//            ->paginate(15);
//
//        return view('product-requests.index', compact(
//            'productRequests'
//        ));
//    }
//
//    public function create(
//        Request $request,
//        Product $product
//    ): View {
//        $user = $request->user();
//
//        $hasPermission = $user->products()
//            ->whereKey($product->id)
//            ->exists();
//
//        abort_unless($hasPermission, 403);
//
//        $product->load([
//            'category:id,name',
//            'unit:id,name,symbol',
//        ]);
//
//        return view('product-requests.create', compact(
//            'product'
//        ));
//    }
//
//    public function store(
//        Request $request,
//        Product $product
//    ): RedirectResponse {
//        $user = $request->user();
//
//        $hasPermission = $user->products()
//            ->whereKey($product->id)
//            ->exists();
//
//        abort_unless($hasPermission, 403);
//
//        $validated = $request->validate([
//            'quantity' => [
//                'required',
//                'integer',
//                'min:1',
//            ],
//            'description' => [
//                'nullable',
//                'string',
//                'max:1000',
//            ],
//        ]);
//
//        if ($validated['quantity'] > $product->quantity) {
//            return back()
//                ->withInput()
//                ->withErrors([
//                    'quantity' => 'So‘ralgan miqdor ombordagi qoldiqdan ko‘p.',
//                ]);
//        }
//
//        ProductRequest::query()->create([
//            'user_id' => $user->id,
//            'product_id' => $product->id,
//            'quantity' => $validated['quantity'],
//            'description' => $validated['description'] ?? null,
//            'status' => 'pending',
//        ]);
//
//        return redirect()
//            ->route('product-requests.index')
//            ->with(
//                'success',
//                'Mahsulot uchun so‘rov muvaffaqiyatli yuborildi.'
//            );
//    }
//
//    public function approved(Request $request): View
//    {
//        $approvedRequests = ProductRequest::query()
//            ->with([
//                'product:id,name,code,unit_id',
//                'product.unit:id,name,symbol',
//            ])
//            ->where('user_id', $request->user()->id)
//            ->where('status', 'approved')
//            ->latest('approved_at')
//            ->paginate(15);
//
//        return view(
//            'product-requests.approved',
//            compact('approvedRequests')
//        );
//    }
//}
