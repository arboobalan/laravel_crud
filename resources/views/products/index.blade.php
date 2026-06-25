@extends('layouts.app')
@section('main')
    <div class="d-flex justify-content-between">
        <h5> <i class="bi bi-journal-richtext"></i> Product Details</h5>
        <a href="products/create" class="btn btn-primary"><i class="bi bi-plus-circle"></i> New Product</a>
    </div>

    <div class="col-md-12 table-responsive mt-3">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>S.NO</th>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>M.R.P</th>
                    <th>Selling Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    @php
                        $index = ($products->currentPage() - 1) * $products->perPage() + $loop->iteration;
                    @endphp
                    <tr>
                        <td>{{ $index }}</td>
                        <td> <img src="products/{{ $product->image }}" alt="bottle" class="product-images"></td>
                        <td>{{ $product->product_name }}</td>
                        <td>{{ $product->mrp }}</td>
                        <td>{{ $product->price }}</td>
                        <td>
                             <a href="products/{{ $product->id }}/show" class="btn btn-info btn-sm"> <i
                                    class="bi bi-eye text-white"></i></a>
                            <a href="products/{{ $product->id }}/edit" class="btn btn-dark btn-sm"> <i
                                    class="bi bi-pencil-square"></i></a>
                            <a href="products/{{ $product->id }}/delete"
                                onclick="return confirm('Are you want to Delete?')" class="btn btn-danger btn-sm"> <i
                                    class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                     @empty
            <tr>
                <td colspan="6" class="text-center">
                    No Products Found
                </td>
            </tr>
        @endforelse
            </tbody>
        </table>
        {{ $products->links() }}
    </div>
@endsection
