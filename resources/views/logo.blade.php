@php
use App\Models\SettingApp;
$logo=SettingApp::first()->logo; 
@endphp
<img src="{{Storage::url($logo)}}" alt="" style="border-radius:50%">