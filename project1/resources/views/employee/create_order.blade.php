{{-- resources/views/employee/create_invoice.blade.php --}}
@extends('layouts.master')

@section('title', 'إنشاء فاتورة جديدة')


@section('content')

<style>
    .green-text {
        color: #41b141;
        text-align: center;
    }

    .form-card {
        border: 0;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .form-card input,
    .form-card select {
        border-radius: 8px;
        border: 1px solid #ccc;
        padding: 8px 12px;
        width: 100%;
        margin-bottom: 12px;
    }

    .form-card input:focus,
    .form-card select:focus {
        border-color: #41b141;
        box-shadow: 0 0 0 0.2rem rgba(65,177,65,0.2);
    }

    .form-card label {
        font-weight: 500;
        display: block;
        margin-bottom: 4px;
    }

    .btn-green {
        background-color: #41b141;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 8px 20px;
    }

    .btn-green:hover {
        background-color: #369c36;
        color: #fff;
    }

    .alert-success {
        background-color: #e6f7e6;
        color: #41b141;
        padding: 8px 12px;
        border-radius: 8px;
        margin-bottom: 12px;
    }

    .alert-error {
        background-color: #f8d7da;
        color: #842029;
        padding: 8px 12px;
        border-radius: 8px;
        margin-bottom: 12px;
    }

</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-6">

            <div class="card form-card p-4">
                <h3 class="green-text fw-bold mb-4 ">📄 إنشاء فاتورة جديدة</h3>

                {{-- Success Message --}}
                @if(session('success'))
                    <div class="alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Error Messages --}}
                @if($errors->any())
                    <div class="alert-error">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>- {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form --}}
                <form action="{{ route('employee.store_invoice') }}" method="POST">
                    @csrf

                    <div>
                        <label>الهاتف</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required>
                    </div>

                    <div>
                        <label>المحافظة</label>
                        <select name="governorate" required>
                            <option value="">اختر المحافظة</option>
                            @foreach($topGovs as $gov)
                                <option value="{{ $gov }}" @if(old('governorate') == $gov) selected @endif>{{ $gov }}</option>
                            @endforeach
                            @foreach($otherGovs as $gov)
                                <option value="{{ $gov }}" @if(old('governorate') == $gov) selected @endif>{{ $gov }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label>العنوان</label>
                        <input type="text" name="address" value="{{ old('address') }}" required>
                    </div>

                    <div>
                        <label>المنتج</label>
                        <input type="text" name="product" value="{{ old('product') }}" required>
                    </div>

                    <div>
                        <label>مدة الضمان</label>
                        <input type="text" name="warranty_period" value="{{ old('warranty_period') }}" required>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn-green">💾 حفظ الفاتورة</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection

