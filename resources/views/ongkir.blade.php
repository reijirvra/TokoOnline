<!DOCTYPE html> 
<html> 
 
<head> 
    <title>Cek Ongkir</title> 
    <meta name="csrf-token" content="{{ csrf_token() }}"> 
</head> 
 
<body> 
 
    <form id="ongkirForm"> 
 
        <!-- PROVINSI --> 
        <select name="province" id="province"> 
            <option value="">Pilih Provinsi</option> 
        </select> 
 
        <!-- KOTA --> 
        <select name="city" id="city"> 
            <option value="">Pilih Kota</option> 
        </select> 
 
        <!-- BERAT --> 
        <input type="number" name="weight" id="weight" placeholder="Berat (gram)"> 
 
        <!-- KURIR --> 
        <select name="courier" id="courier"> 
            <option value="">Pilih Kurir</option> 
            <option value="jne">JNE</option> 
            <option value="tiki">TIKI</option> 
            <option value="pos">POS Indonesia</option> 
        </select> 
 
        <button type="submit">Cek Ongkir</button> 
 
    </form> 
 
    <div id="result"></div> 
 
<script> 
document.addEventListener('DOMContentLoaded', function () {
     // ========================= 
    // LOAD PROVINCES 
    // ========================= 
    fetch('/api/provinces') 
 
    .then(res => res.json()) 
 
    .then(res => { 
 
        console.log("PROVINCES:", res); 
 
        let provinceSelect = 
            document.getElementById('province'); 
 
        provinceSelect.innerHTML = 
            '<option value="">Pilih Provinsi</option>'; 
 
        res.data.forEach(province => { 
 
            let option = 
                document.createElement('option'); 
 
            option.value = 
                province.name.split(' ')[0]; 
 
            option.textContent = 
                province.name; 
 
            provinceSelect.appendChild(option); 
 
        }); 
 
    }); 
 
 
    // ========================= 
    // LOAD CITIES 
    // ========================= 
    document.getElementById('province') 
 
    .addEventListener('change', function () { 
 
        let provinceName = this.value;
         fetch(`/api/cities?search=${provinceName}`) 
 
        .then(res => res.json()) 
 
        .then(res => { 
 
            console.log("CITIES:", res); 
 
            let citySelect = 
                document.getElementById('city'); 
 
            citySelect.innerHTML = 
                '<option value="">Pilih Kota</option>'; 
 
            if (!res.data) { 
 
                citySelect.innerHTML = 
                    '<option value="">Kota tidak ditemukan</option>'; 
 
                return; 
            } 
 
            res.data.forEach(city => { 
 
                let option = 
                    document.createElement('option'); 
 
                option.value = 
                    city.id; 
 
                option.textContent = 
                    city.label; 
 
                citySelect.appendChild(option); 
 
            }); 
 
        }); 
 
    }); 
 
 
    // ========================= 
    // HITUNG ONGKIR
     // ========================= 
    document.getElementById('ongkirForm') 
 
    .addEventListener('submit', function (e) { 
 
        e.preventDefault(); 
 
        let city = 
            document.getElementById('city').value; 
 
        let weight = 
            document.getElementById('weight').value; 
 
        let courier = 
            document.getElementById('courier').value; 
 
        console.log("CITY:", city); 
 
        if (!city || !weight || !courier) { 
 
            alert("Harap isi semua data!"); 
 
            return; 
        } 
 
        fetch('/api/cost', { 
 
            method: 'POST', 
 
            headers: { 
 
                'Content-Type': 'application/json', 
 
                'X-CSRF-TOKEN': 
                document.querySelector( 
                    'meta[name="csrf-token"]' 
                ).content 
 
            }, 
 
            body: JSON.stringify({ 
 
                origin: 1391, 
                destination: 1376, 
                weight: 1000,
                  courier: courier 
 
            }) 
 
        }) 
 
        .then(res => res.json()) 
 
        .then(res => { 
 
            console.log("ONGKIR:", res); 
 
            let resultDiv = 
                document.getElementById('result'); 
 
            resultDiv.innerHTML = ''; 
 
            if (!res.data || res.data.length === 0) { 
 
                resultDiv.innerHTML = 
                    'Ongkir tidak ditemukan 😢'; 
 
                return; 
            } 
 
            res.data.forEach(item => { 
 
                let div = 
                    document.createElement('div'); 
 
                div.innerHTML = ` 
                <b>Kurir:</b> ${item.code || '-'} <br> 
                <b>Service:</b> ${item.service || '-'} <br> 
                <b>Ongkir:</b> Rp.${item.cost || 0} <br> 
                <b>Estimasi:</b> ${item.etd || '-'}  
                <hr> 
            `; 
 
                resultDiv.appendChild(div); 
 
            }); 
 
        }) 
 
        .catch(err => {
            console.log(err); 
        }); 
    }); 
}); 
</script> 

</body> 
</html>