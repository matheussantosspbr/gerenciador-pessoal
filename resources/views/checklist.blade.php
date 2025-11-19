@extends('layouts.user.app')
@section('content')
<section class="py-10 pr-8">
    <div class="flex items-center justify-center flex-row mb-10">
        <input type="text" name="item-name" class="w-96 px-4 py-2 border border-gray-300 rounded-lg" placeholder="Adicionar item" />
        <button id="add-item" class="ml-4 flex items-center justify-center w-12 h-10 text-white bg-blue-500 rounded-lg">
            <i class="fa-solid fa-plus"></i>
        </button>
    </div>

    

<div class="relative overflow-x-auto">
    <table class="w-full text-sm text-left rtl:text-right text-gray-500">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3">
                    status
                </th>
                <th scope="col" class="px-6 py-3">
                    name
                </th>
                <th scope="col" class="px-6 py-3">
                    Ação
                </th>
            </tr>
        </thead>
        <tbody>
            <tr class="bg-white border-b border-gray-200">
                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                    <input type="checkbox" name="" id="">
                </th>
                <td class="px-6 py-4">
                    Arrumar a Cozinha
                </td>
                <td class="px-6 py-4">
                    <button>delete</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>

</section>
<script>
    $('#add-item').on('click', function () {
        alert('Please')
    });
</script>
@endsection