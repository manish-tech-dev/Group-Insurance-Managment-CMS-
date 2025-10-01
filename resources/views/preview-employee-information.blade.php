@php
$isShowLayout = isset($isShowLayout) ? $isShowLayout : true;
@endphp

@if($isShowLayout)
    <x-app-layout>
        @section('title', 'Preview Employee Details')
        @include('employee-information_content', compact('employeeDetail'))
    </x-app-layout>
@else
<div class="emp-container-content">
    @include('employee-information_content', compact('employeeDetail'))
</div>
@endif 