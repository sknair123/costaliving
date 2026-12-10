<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class SiteController extends Controller
{
    private function homes(): array { return [
        ['slug'=>'the-sunroom','name'=>'The Sunroom','area'=>'Indiranagar','type'=>'Design-led apartment','beds'=>2,'guests'=>4,'price'=>6200,'image'=>'photo-1600210492486-724fe5c67fb0','tag'=>'Guest favourite','desc'=>'A light-filled, quietly soulful home tucked into one of Bangalore’s most loved neighbourhoods.'],
        ['slug'=>'casa-carmine','name'=>'Casa Carmine','area'=>'Koramangala','type'=>'Heritage bungalow','beds'=>3,'guests'=>6,'price'=>8900,'image'=>'photo-1600607687939-ce8a6c25118c','tag'=>'A little more room','desc'=>'Slow mornings, leafy corners and thoughtful details in a beautiful independent home.'],
        ['slug'=>'the-canopy','name'=>'The Canopy','area'=>'Whitefield','type'=>'Garden residence','beds'=>2,'guests'=>4,'price'=>7100,'image'=>'photo-1600566753086-00f18fb6b3ea','tag'=>'For the weekend','desc'=>'A calm, contemporary hideaway with room to breathe and a garden just outside.'],
        ['slug'=>'olive-house','name'=>'Olive House','area'=>'Jubilee Hills','type'=>'Penthouse apartment','beds'=>3,'guests'=>6,'price'=>10500,'image'=>'photo-1600607687920-4e2a09cf159d','tag'=>'City views','desc'=>'A considered city home with generous spaces, warm light and a lovely skyline.'],
        ['slug'=>'little-house','name'=>'Little House','area'=>'Jayanagar','type'=>'Private studio','beds'=>1,'guests'=>2,'price'=>4200,'image'=>'photo-1600210491369-e753d80a41f3','tag'=>'A slower stay','desc'=>'An intimate, beautifully pared-back space for a restful Bangalore stay.'],
        ['slug'=>'house-of-light','name'=>'House of Light','area'=>'Indiranagar','type'=>'Garden apartment','beds'=>2,'guests'=>4,'price'=>6800,'image'=>'photo-1600566753190-17f0baa2a6c3','tag'=>'Design lover’s pick','desc'=>'Natural textures and easy indoor-outdoor living, moments from the neighbourhood buzz.'],
    ]; }
    public function home() { return view('home', ['homes'=>array_slice($this->homes(),0,3)]); }
    public function stays(Request $request) { $homes=$this->homes(); if($area=$request->query('area')) $homes=array_values(array_filter($homes,fn($h)=>str_contains(strtolower($h['area']),strtolower($area)))); return view('stays.index',['homes'=>$homes]); }
    public function show(string $slug) { $home=collect($this->homes())->firstWhere('slug',$slug); abort_unless($home,404); return view('stays.show',['home'=>$home,'similar'=>array_slice($this->homes(),0,3)]); }
    public function enquiry(Request $request) { if ($request->filled('website')) return back()->with('sent',true); $data=$request->validate(['name'=>'required|string|max:120','email'=>'required|email:rfc|max:190','phone'=>'nullable|string|max:40','message'=>'required|string|max:4000']); DB::table('enquiries')->insert([...$data,'handled'=>false,'created_at'=>now(),'updated_at'=>now()]); return back()->with('sent',true); }
    public function book(string $slug, Request $request) { $home=collect($this->homes())->firstWhere('slug',$slug); abort_unless($home,404); DB::table('airbnb_clicks')->insert(['property_slug'=>$home['slug'],'ip_hash'=>hash('sha256',(string)$request->ip().config('app.key')),'user_agent'=>substr((string)$request->userAgent(),0,500),'referrer'=>substr((string)$request->headers->get('referer'),0,500),'created_at'=>now()]); $url='https://www.airbnb.com/s/'.rawurlencode($home['area'].'-Bengaluru--India').'/homes?utm_source=costaliving_website'; return redirect()->away($url); }
}
