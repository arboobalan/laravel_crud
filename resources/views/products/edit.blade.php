@extends('layouts.app')
@section('main')
    <h5><i class="bi bi-pencil-square"></i> Edit Product</h5>
    <hr>
    <nav class="my-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item active"> Edit Product</li>
        </ol>
    </nav>
    <div class="col-md-8">
        <form action="/products/{{$product->id}}/update" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row mb-3">
                <div class="col-md-12">
                    <label for="product_name" class="form-label"> Product Name</label>
                    <input type="text" name="product_name" id="product_name"
                        class="form-control @if ($errors->has('product_name')) {{ 'is-invalid' }} @endif"
                        value="{{ old('product_name', $product->product_name) }}" placeholder="Enter the Product Name">
                    @if ($errors->has('product_name'))
                        <div class="invalid-feedback">{{ $errors->first('product_name') }}</div>
                    @endif
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="mrp" class="form-label"> M.R.P</label>
                    <input type="text" name="mrp" id="mrp"
                        class="form-control @if ($errors->has('mrp')) {{ 'is-invalid' }} @endif"
                        value="{{ old('mrp', $product->mrp) }}" placeholder="Enter the MRP">
                    @if ($errors->has('mrp'))
                        <div class="invalid-feedback">{{ $errors->first('mrp') }}</div>
                    @endif
                </div>
                <div class="col-md-6">
                    <label for="price" class="form-label"> Selling Price</label>
                    <input type="text" name="price" id="price"
                        class="form-control @if ($errors->has('price')) {{ 'is-invalid' }} @endif"
                        value="{{ old('price', $product->price) }}" placeholder="Enter the Price">
                    @if ($errors->has('price'))
                        <div class="invalid-feedback">{{ $errors->first('price') }}</div>
                    @endif
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-12">
                    <label for="description" class="form-label"> Description</label>
                    <textarea name="description" id="description"
                        class="form-control @if ($errors->has('description')) {{ 'is-invalid' }} @endif"
                        placeholder="Enter the Description">{{ old('description', $product->description) }} </textarea>
                    @if ($errors->has('description'))
                        <div class="invalid-feedback">{{ $errors->first('description') }}</div>
                    @endif
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-12">
                    <label for="image" class="form-label"> Product Image</label>
                    <input type="file" name="image" id="image"
                        class="form-control @if ($errors->has('image')) {{ 'is-invalid' }} @endif">
                    @if ($errors->has('image'))
                        <div class="invalid-feedback">{{ $errors->first('image') }}</div>
                    @endif
                </div>
            </div>

            <div class="mb-3">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-plus-circle"></i> Update
                    Product</button>
                <button type="reset" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Clear</button>
            </div>

        </form>
    </div>
@endsection
