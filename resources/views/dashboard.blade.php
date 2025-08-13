<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    @extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    {{-- Top cards --}}
    <div class="bg-white p-4 rounded shadow text-center">
        <p class="text-2xl font-bold">1000</p>
        <p class="text-gray-500">CUSTOMERS</p>
    </div>
    <div class="bg-white p-4 rounded shadow text-center">
        <p class="text-2xl font-bold">1252</p>
        <p class="text-gray-500">REVENUE</p>
    </div>
    <div class="bg-white p-4 rounded shadow text-center">
        <p class="text-2xl font-bold">600</p>
        <p class="text-gray-500">GROWTH</p>
    </div>
    <div class="bg-white p-4 rounded shadow text-center">
        <p class="text-2xl font-bold">3550</p>
        <p class="text-gray-500">RETURNS</p>
    </div>

    {{-- Conversion Rate --}}
    <div class="bg-white p-4 rounded shadow col-span-2">
        <h3 class="text-gray-500">53.94% <span class="text-sm">Conversion Rate</span></h3>
        <div class="mt-4 h-32 bg-purple-100 flex items-center justify-center">[Graph]</div>
    </div>

    {{-- Orders Delivered --}}
    <div class="bg-white p-4 rounded shadow col-span-2">
        <h3 class="text-gray-500">1432 <span class="text-sm">Order Delivered</span></h3>
        <div class="mt-4 h-32 bg-purple-100 flex items-center justify-center">[Bar Chart]</div>
    </div>

    {{-- Sales Report --}}
    <div class="bg-white p-4 rounded shadow col-span-4">
        <h3 class="font-bold text-lg">Department wise monthly sales report</h3>
        <div class="mt-4 h-48 bg-purple-100 flex items-center justify-center">[Line Chart]</div>
    </div>

    {{-- Customer Satisfaction --}}
    <div class="bg-white p-4 rounded shadow col-span-2">
        <h3 class="font-bold">Customer Satisfaction</h3>
        <div class="mt-4 h-40 bg-purple-100 flex items-center justify-center">[Pie Chart]</div>
    </div>

    {{-- Total Profit --}}
    <div class="bg-white p-4 rounded shadow text-center">
        <p class="text-gray-500 mt-20">Total Profit</p>
        <p class="text-2xl font-bold">$1,783</p>
    </div>

    {{-- Average Price --}}
    <div class="bg-white p-4 rounded shadow text-center">
        <p class="text-gray-500 mt-20">Average Price</p>
        <p class="text-2xl font-bold">$6,780</p>
    </div>

    {{-- Total Orders --}}
    <div class="bg-purple-500 text-white p-4 rounded shadow text-center">
        <p>Total Orders</p>
        <p class="text-2xl font-bold">15,830</p>
    </div>

    {{-- Product Sold --}}
    <div class="bg-purple-500 text-white p-4 rounded shadow text-center">
        <p>Product Sold</p>
        <p class="text-2xl font-bold">6,784</p>
    </div>
</div>
@endsection

</body>
</html>