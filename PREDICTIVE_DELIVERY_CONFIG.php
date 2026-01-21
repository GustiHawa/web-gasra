/* =============================================
   GOOGLE MAPS API CONFIGURATION
   Add this to: application/config/config.php
   ============================================= */

/*
|--------------------------------------------------------------------------
| Google Maps API Key (for Predictive Delivery)
|--------------------------------------------------------------------------
|
| Your Google Maps API Key untuk real-time traffic analysis
| Get your key from: https://console.cloud.google.com/google/maps-apis
| 
| Required APIs:
| - Distance Matrix API
| - Directions API
| - Places API (optional)
|
| Cara menggunakan:
| 1. Buka https://console.cloud.google.com/
| 2. Create new project atau pilih existing project
| 3. Enable APIs: Distance Matrix API, Directions API
| 4. Create credentials (API Key)
| 5. Copy API key ke bawah ini
|
*/
$config['google_maps_api_key'] = 'YOUR_GOOGLE_MAPS_API_KEY_HERE';


/* =============================================
   INSTALLATION GUIDE
   ============================================= */

/*

LANGKAH INSTALASI PREDICTIVE DELIVERY SYSTEM:

1. EXECUTE SQL (Database Setup)
   - Jalankan file: PREDICTIVE_DELIVERY_SYSTEM.sql
   - Ini akan create table predictive_analytics dan SP sp_predict_delivery_schedule
   
2. GOOGLE MAPS API KEY (Optional untuk production)
   - Copy line di atas ($config['google_maps_api_key']) 
   - Paste ke: application/config/config.php (di baris paling bawah)
   - Ganti 'YOUR_GOOGLE_MAPS_API_KEY_HERE' dengan API key asli
   
3. TEST FITUR
   - Akses: http://localhost/web-gasra-v3/predictive
   - Pilih delivery date
   - Click "Generate Prediction" untuk dummy data
   - Click "Use Google Maps" untuk real-time traffic (perlu API key)

4. UPDATE LATITUDE/LONGITUDE CUSTOMER (Optional)
   - Tambahkan columns latitude & longitude ke master_customer
   - Isi dengan koordinat customer untuk akurasi lebih baik
   
5. CONTOH QUERY TEST
   ```sql
   -- Test SP predict delivery
   EXEC sp_predict_delivery_schedule 
       @delivery_date = '2026-01-22',
       @zona = NULL,
       @id_customer = NULL,
       @departure_time = '08:00';
   
   -- Check predictions
   SELECT * FROM predictive_analytics 
   WHERE delivery_date = '2026-01-22'
   ORDER BY risk_score DESC;
   ```

FITUR YANG TERSEDIA:
✓ Traffic analysis (GREEN/YELLOW/RED)
✓ Traffic light counting (1 per 2km)
✓ Risk scoring (formula: Traffic×0.4 + Lights×0.3 + Distance×0.2 + Time×0.1)
✓ Alternative route suggestion
✓ Delay probability calculation
✓ Optimized route sequence
✓ Integration dengan Google Maps API (optional)

PRICING GOOGLE MAPS API (per Jan 2026):
- Distance Matrix: $0.005 per element
- Directions: $0.005 per request
- Free tier: $200 credit/bulan (~40,000 requests)

*/
