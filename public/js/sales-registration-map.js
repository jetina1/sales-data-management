(function(){
    // Categories and business types (provided by user)
    const categories = [
  {
    "category": "Retail",
    "businessTypes": [
      "Grocery",
      "Mini Market",
      "Supermarket",
      "Convenience Store",
      "Kiosk",
      "General Merchandise"
    ]
  },
  {
    "category": "Food & Beverage",
    "businessTypes": [
      "Restaurant",
      "Café",
      "Coffee Shop",
      "Bakery",
      "Butcher",
      "Juice Bar",
      "Fast Food",
      "Bar",
      "Lounge",
      "Catering"
    ]
  },
  {
    "category": "Fashion & Beauty",
    "businessTypes": [
      "Clothing Store",
      "Shoe Store",
      "Tailoring",
      "Cosmetics Shop",
      "Beauty Salon",
      "Barber Shop",
      "Spa",
      "Jewelry Shop"
    ]
  },
  {
    "category": "Health",
    "businessTypes": [
      "Pharmacy",
      "Drug Store",
      "Clinic",
      "Hospital",
      "Medical Laboratory",
      "Optical Shop",
      "Dental Clinic"
    ]
  },
  {
    "category": "Electronics & Technology",
    "businessTypes": [
      "Mobile Phone Shop",
      "Electronics Store",
      "Computer Shop",
      "Printer & Copier Shop",
      "Repair Center"
    ]
  },
  {
    "category": "Home & Furniture",
    "businessTypes": [
      "Furniture Store",
      "Home Appliances",
      "Kitchenware",
      "Home Decor",
      "Mattress Store"
    ]
  },
  {
    "category": "Construction & Hardware",
    "businessTypes": [
      "Hardware Store",
      "Building Materials",
      "Paint Shop",
      "Plumbing Supplies",
      "Electrical Supplies"
    ]
  },
  {
    "category": "Agriculture",
    "businessTypes": [
      "Farm",
      "Agro Dealer",
      "Seed Supplier",
      "Fertilizer Shop",
      "Veterinary Shop",
      "Animal Feed Store"
    ]
  },
  {
    "category": "Automotive",
    "businessTypes": [
      "Garage",
      "Auto Spare Parts",
      "Car Wash",
      "Tire Shop",
      "Vehicle Dealership",
      "Motorcycle Shop"
    ]
  },
  {
    "category": "Transport & Logistics",
    "businessTypes": [
      "Taxi Service",
      "Bus Operator",
      "Trucking",
      "Courier Service",
      "Logistics Company",
      "Freight Forwarder"
    ]
  },
  {
    "category": "Hospitality & Tourism",
    "businessTypes": [
      "Hotel",
      "Lodge",
      "Guest House",
      "Resort",
      "Tour Operator",
      "Travel Agency"
    ]
  },
  {
    "category": "Financial Services",
    "businessTypes": [
      "Microfinance",
      "Insurance Agency",
      "Forex Bureau",
      "SACCO",
      "Payment Agent"
    ]
  },
  {
    "category": "Education",
    "businessTypes": [
      "School",
      "College",
      "University",
      "Training Center",
      "Tutorial Center",
      "Bookshop",
      "Stationery"
    ]
  },
  {
    "category": "Professional Services",
    "businessTypes": [
      "Law Firm",
      "Accounting Firm",
      "Consultancy",
      "Marketing Agency",
      "IT Services",
      "Design Studio"
    ]
  },
  {
    "category": "Manufacturing",
    "businessTypes": [
      "Food Processing",
      "Textile Factory",
      "Furniture Manufacturing",
      "Metal Works",
      "Plastic Products",
      "Printing Press"
    ]
  },
  {
    "category": "Wholesale & Distribution",
    "businessTypes": [
      "Wholesaler",
      "Distributor",
      "Importer",
      "Exporter"
    ]
  },
  {
    "category": "Real Estate",
    "businessTypes": [
      "Real Estate Agency",
      "Property Management",
      "Construction Developer"
    ]
  },
  {
    "category": "Entertainment",
    "businessTypes": [
      "Cinema",
      "Event Hall",
      "Gaming Center",
      "Photography Studio",
      "Music Studio"
    ]
  },
  {
    "category": "Telecommunications",
    "businessTypes": [
      "Mobile Money Agent",
      "Airtime Dealer",
      "Telecom Shop",
      "Internet Café"
    ]
  },
  {
    "category": "Government & Public",
    "businessTypes": [
      "Government Office",
      "Public Institution"
    ]
  },
  {
    "category": "NGO & Associations",
    "businessTypes": [
      "NGO",
      "Charity",
      "Cooperative",
      "Association"
    ]
  },
  {
    "category": "Religious Institutions",
    "businessTypes": [
      "Church",
      "Mosque",
      "Religious Organization"
    ]
  },
  {
    "category": "Other",
    "businessTypes": [
      "Other"
    ]
  }
];

    function ensureLeaflet(callback){
        if(window.L) return callback();
        // add css
        if(!document.querySelector('link[data-leaflet]')){
            const link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
            link.setAttribute('data-leaflet','1');
            document.head.appendChild(link);
        }
        if(!document.querySelector('script[data-leaflet]')){
            const script = document.createElement('script');
            script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
            script.setAttribute('data-leaflet','1');
            script.onload = callback;
            document.body.appendChild(script);
        } else {
            // already loading
            const existing = document.querySelector('script[data-leaflet]');
            existing.addEventListener('load', callback);
        }
    }

    document.addEventListener('DOMContentLoaded', function(){
        const categoryEl = document.getElementById('business_category');
        const typeEl = document.getElementById('business_type');
        if(categoryEl && typeEl){
            // populate categories
            categories.forEach(c => {
                const opt = document.createElement('option');
                opt.value = c.category;
                opt.textContent = c.category;
                categoryEl.appendChild(opt);
            });

            // on change populate types
            categoryEl.addEventListener('change', function(){
                const sel = categories.find(c => c.category === this.value);
                typeEl.innerHTML = '';
                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = sel ? 'Please select' : 'Please select category first';
                typeEl.appendChild(placeholder);
                if(!sel) return;
                sel.businessTypes.forEach(bt => {
                    const o = document.createElement('option');
                    o.value = bt;
                    o.textContent = bt;
                    typeEl.appendChild(o);
                });
                // restore previous selection if matches
                const prev = typeEl.getAttribute('data-prev');
                if(prev){
                    typeEl.value = prev;
                }
            });
        }

        // Inline map + device geolocation
        const useDeviceBtn = document.getElementById('use-device-location');
        const locationDisplay = document.getElementById('location_display');
        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');
        const mapContainer = document.getElementById('map-inline');
        let map;
        let marker;

        function setLocation(lat, lng){
          if(!lat || !lng) return;
          if(latInput) latInput.value = parseFloat(lat).toFixed(6);
          if(lngInput) lngInput.value = parseFloat(lng).toFixed(6);
          if(locationDisplay) locationDisplay.value = `${parseFloat(lat).toFixed(6)}, ${parseFloat(lng).toFixed(6)}`;
          if(map && marker){
            marker.setLatLng([lat,lng]);
            map.setView([lat,lng], 15);
          }
        }

        function requestDeviceLocation(successCb, errorCb){
          if(!navigator.geolocation){
            if(errorCb) errorCb(new Error('Geolocation not available'));
            return;
          }
          navigator.geolocation.getCurrentPosition(function(pos){
            const lat = pos.coords.latitude;
            const lng = pos.coords.longitude;
            setLocation(lat,lng);
            if(successCb) successCb(lat,lng);
          }, function(err){
            if(errorCb) errorCb(err);
          }, {enableHighAccuracy: true, timeout: 10000});
        }

        if(mapContainer){
          ensureLeaflet(initInlineMap);

          function initInlineMap(){
            if(map) return;
            map = L.map('map-inline');
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
              attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const latVal = parseFloat(latInput && latInput.value) || null;
            const lngVal = parseFloat(lngInput && lngInput.value) || null;
            if(latVal && lngVal){
              map.setView([latVal,lngVal], 15);
              marker = L.marker([latVal,lngVal], {draggable: true}).addTo(map);
            } else {
              map.setView([9.0,38.7], 13);
              marker = L.marker([9.0,38.7], {draggable: true}).addTo(map);
              requestDeviceLocation(function(lat,lng){
                marker.setLatLng([lat,lng]);
                map.setView([lat,lng], 15);
                setLocation(lat,lng);
              }, function(){ /* ignore */ });
            }

            map.on('click', function(e){
              marker.setLatLng(e.latlng);
              setLocation(e.latlng.lat, e.latlng.lng);
            });

            marker.on('dragend', function(){
              const p = marker.getLatLng();
              setLocation(p.lat,p.lng);
            });

            // ensure map sizing
            setTimeout(function(){ if(map) map.invalidateSize(); }, 300);
          }

          // OK button simply ensures hidden inputs are filled (they already are via setLocation)
          const selectBtn = document.getElementById('select-location');
          if(selectBtn){
            selectBtn.addEventListener('click', function(){
              if(marker){
                const p = marker.getLatLng();
                setLocation(p.lat,p.lng);
              }
              // optionally provide a small visual confirmation
              selectBtn.classList.add('btn-success');
              setTimeout(()=> selectBtn.classList.remove('btn-success'), 800);
            });
          }
        }

        if(useDeviceBtn){
          useDeviceBtn.addEventListener('click', function(){
            requestDeviceLocation(function(lat,lng){
              setLocation(lat,lng);
            }, function(err){
              // optionally show an alert if location unavailable
              console.warn('Device location not available', err);
            });
          });
        }

        // attempt to auto-populate from device on load (graceful)
        try{
          requestDeviceLocation(function(lat,lng){
            // noop beyond setLocation
          }, function(){ /* ignore errors silently */ });
        }catch(e){ /* ignore */ }


    });
})();
