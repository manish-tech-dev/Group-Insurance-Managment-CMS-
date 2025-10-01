<x-app-layout>
    @section('title', 'Dashboard')
    <div>
        @include('preview-employee-information', compact('isShowLayout'))
    </div>
</x-app-layout>
   