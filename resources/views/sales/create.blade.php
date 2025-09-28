@extends('layouts.app')

@section('content')
    <h2>Create New Sale</h2>

    <form id="saleForm">
        @csrf
        <div class="mb-3">
            <label for="user_id" class="form-label">Select Customer</label>
            <select name="user_id" id="user_id" class="form-select" required>
                <option value="">-- Select Customer --</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="sale_date" class="form-label">Sale Date</label>
            <input type="date" name="sale_date" id="sale_date" value="{{ date('Y-m-d') }}" class="form-control" required>
        </div>

        <h4>Products</h4>
        <table class="table table-bordered" id="saleItemsTable">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price (auto fetched)</th>
                    <th>Quantity</th>
                    <th>Discount</th>
                    <th>Amount</th>
                    <th><button type="button" class="btn btn-success btn-sm" id="addRowBtn">+</button></th>
                </tr>
            </thead>
            <tbody>
                <!-- Dynamic rows here -->
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="text-end"><strong>Total:</strong></td>
                    <td><input type="text" id="totalAmount" class="form-control" readonly value="0"></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

        <button type="submit" class="btn btn-primary">Submit Sale</button>
    </form>

    <div id="formFeedback" class="mt-3"></div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let products = @json($products);
    let saleItemsTableBody = $('#saleItemsTable tbody');

    function formatCurrency(value) {
        return parseFloat(value).toFixed(2);
    }

    function recalcTotal() {
        let total = 0;
        $('#saleItemsTable tbody tr').each(function() {
            let qty = parseFloat($(this).find('.qty').val()) || 0;
            let price = parseFloat($(this).find('.price').val()) || 0;
            let discount = parseFloat($(this).find('.discount').val()) || 0;
            let amount = (price * qty) - discount;
            amount = amount < 0 ? 0 : amount;
            $(this).find('.amount').val(formatCurrency(amount));
            total += amount;
        });
        $('#totalAmount').val(formatCurrency(total));
    }

    function createRow() {
        let row = $('<tr>');

        // Product select
        let productSelect = $('<select class="form-select product" required></select>');
        productSelect.append('<option value="">-- Select Product --</option>');
        products.forEach(product => {
            productSelect.append(`<option value="${product.id}">${product.name}</option>`);
        });

        row.append($('<td>').append(productSelect));

        // Price input (readonly)
        row.append('<td><input type="text" class="form-control price" readonly></td>');

        // Quantity input
        row.append('<td><input type="number" min="1" class="form-control qty" value="1" required></td>');

        // Discount input
        row.append('<td><input type="number" min="0" step="0.01" class="form-control discount" value="0"></td>');

        // Amount input (readonly)
        row.append('<td><input type="text" class="form-control amount" readonly value="0"></td>');

        // Remove button
        row.append('<td><button type="button" class="btn btn-danger btn-sm removeRowBtn">-</button></td>');

        saleItemsTableBody.append(row);
    }

    // Add first row by default
    createRow();

    // Add new row
    $('#addRowBtn').click(function() {
        createRow();
    });

    // Remove row
    $(document).on('click', '.removeRowBtn', function() {
        $(this).closest('tr').remove();
        recalcTotal();
    });

    // On product change, fetch price dynamically
    $(document).on('change', '.product', function() {
        let productId = $(this).val();
        let priceInput = $(this).closest('tr').find('.price');
        if(productId) {
            $.ajax({
                url: `/product-price/${productId}`,
                type: 'GET',
                success: function(res) {
                    priceInput.val(parseFloat(res.price).toFixed(2));
                    recalcTotal();
                },
                error: function() {
                    priceInput.val('0.00');
                    recalcTotal();
                }
            });
        } else {
            priceInput.val('0.00');
            recalcTotal();
        }
    });

    // On quantity or discount change, recalc total
    $(document).on('input', '.qty, .discount', function() {
        recalcTotal();
    });

    // Submit form via AJAX
    $('#saleForm').submit(function(e) {
        e.preventDefault();

        let formData = {
            user_id: $('#user_id').val(),
            sale_date: $('#sale_date').val(),
            items: [],
            _token: $('meta[name="csrf-token"]').attr('content')
        };

        let valid = true;

        $('#saleItemsTable tbody tr').each(function() {
            let product_id = $(this).find('.product').val();
            let quantity = $(this).find('.qty').val();
            let price = $(this).find('.price').val();
            let discount = $(this).find('.discount').val();

            if(!product_id || quantity <= 0 || price < 0) {
                valid = false;
                return false; // break
            }

            formData.items.push({
                product_id: product_id,
                quantity: quantity,
                price: price,
                discount: discount ? discount : 0
            });
        });

        if(!valid) {
            $('#formFeedback').html('<div class="alert alert-danger">Please fill all product details correctly.</div>');
            return;
        }

        $.ajax({
            url: '{{ route("sales.store") }}',
            type: 'POST',
            data: formData,
            success: function(res) {
                if(res.success) {
                    $('#formFeedback').html('<div class="alert alert-success">' + res.message + '</div>');
                    $('#saleForm')[0].reset();
                    saleItemsTableBody.empty();
                    createRow();
                    $('#totalAmount').val('0');
                } else {
                    $('#formFeedback').html('<div class="alert alert-danger">' + res.message + '</div>');
                }
            },
            error: function(xhr) {
                let err = 'An error occurred.';
                if(xhr.responseJSON && xhr.responseJSON.message){
                    err = xhr.responseJSON.message;
                }
                $('#formFeedback').html('<div class="alert alert-danger">' + err + '</div>');
            }
        });
    });
});
</script>
@endpush
