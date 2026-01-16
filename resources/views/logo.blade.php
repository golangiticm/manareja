@php
    use App\Models\SettingApp;
    $logo = SettingApp::first()?->logo;
@endphp

@if ($logo)
    <img 
        src="{{ Storage::url($logo) }}" 
        alt="Logo" 
        style="width:3.2rem;height:3.2rem;border-radius:50%;object-fit:cover;"
    >
@else
    <img 
        src="{{ asset('images/favicon.png') }}" 
        alt="Default Logo" 
        style="width:3.2rem;height:3.2rem;border-radius:50%;object-fit:cover;"
    >
@endif
