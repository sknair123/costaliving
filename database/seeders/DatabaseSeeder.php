<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Property;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $homes = [
            ['The Sunroom','the-sunroom','Indiranagar','apartment',2,2,4,6200,'photo-1600210492486-724fe5c67fb0'],
            ['Casa Carmine','casa-carmine','Koramangala','villa',3,3,6,8900,'photo-1600607687939-ce8a6c25118c'],
            ['The Canopy','the-canopy','Whitefield','apartment',2,2,4,7100,'photo-1600566753086-00f18fb6b3ea'],
            ['Olive House','olive-house','Jubilee Hills','penthouse',3,3,6,10500,'photo-1600607687920-4e2a09cf159d'],
            ['Little House','little-house','Jayanagar','studio',1,1,2,4200,'photo-1600210491369-e753d80a41f3'],
            ['House of Light','house-of-light','Indiranagar','apartment',2,2,4,6800,'photo-1600566753190-17f0baa2a6c3'],
        ];
        foreach ($homes as [$title,$slug,$area,$type,$beds,$baths,$guests,$price,$image]) {
            Property::updateOrCreate(['slug'=>$slug], ['title'=>$title,'short_description'=>'Thoughtfully made home in '.$area,'description'=>'A warm, considered home with all the comforts for an easy stay in Bangalore.','area'=>$area,'city'=>'Bangalore','property_type'=>$type,'bedrooms'=>$beds,'bathrooms'=>$baths,'max_guests'=>$guests,'price_per_night'=>$price,'airbnb_url'=>'https://www.airbnb.com/s/'.rawurlencode($area.'-Bengaluru--India').'/homes','amenities'=>['Wi-Fi','Kitchen','Air conditioning','Self check-in'],'house_rules'=>'No smoking. Please respect the neighbours.','cover_image'=>'https://images.unsplash.com/'.$image.'?auto=format&fit=crop&w=1400&q=85','is_featured'=>true,'status'=>'published']);
        }
    }
}
