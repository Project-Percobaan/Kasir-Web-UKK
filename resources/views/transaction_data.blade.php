@extends('templates.layout')

@section('title', 'Transaction')

@section('content')

<style>
    .container-box {
        background: #ddd;
        padding: 40px;
        border-radius: 20px;
        display: flex;
        justify-content: space-between;
    }
    .left, .right { width: 48%; }
    .title { color: #7b0000; font-weight: bold; font-size: 22px; margin-bottom: 20px; }
    .product-item { margin-bottom: 15px; }
    .product-name { font-size: 18px; }
    .product-price { color: #666; }
    .total-row { display: flex; justify-content: space-between; margin-top: 30px; font-size: 22px; }
    .input-group { margin-bottom: 20px; }
    .input-group label { display: block; margin-bottom: 5px; }
    .input-group input, .input-group select { width: 100%; padding: 10px; border-radius: 10px; border: none; background: #ccc; }
    .note { color: red; font-size: 13px; margin-left: 5px; }
    .warning { color: red; font-size: 13px; margin-top: 5px; display: none; }
    .btn-submit { margin-top: 30px; float: right; background: #7b0000; color: white; padding: 12px 40px; border: none; border-radius: 10px; font-size: 16px; cursor: pointer; }
    
    /* Style untuk kotak hasil pencarian member */
    #memberResult {
        margin-top: 10px;
        background: #fdfdfd;
        padding: 15px;
        border-radius: 10px;
        border: 1px solid #7b0000;
    }
</style>

<h1>Transaction</h1>

<form id="mainForm" method="POST">
    @csrf
    {{-- Hidden Inputs untuk mengirim data produk --}}
    @foreach($products as $index => $item)
        <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $item->id }}">
        <input type="hidden" name="items[{{ $index }}][qty]" value="{{ $item->qty }}">
    @endforeach

    <div class="container-box">
        <div class="left">
            <div class="title">Produk Yang Dipilih</div>
            @foreach($products as $item)
            <div class="product-item">
                <div class="product-name">{{ $item->name }}</div>
                <div class="product-price">Rp. {{ number_format($item->price,0,',','.') }} x {{ $item->qty }}</div>
                <div>Rp. {{ number_format($item->subtotal,0,',','.') }}</div>
            </div>
            @endforeach
            <div class="total-row">
                <div>Total</div>
                <div>Rp. {{ number_format($total,0,',','.') }}</div>
            </div>
        </div>

        <div class="right">
            <div class="input-group">
                <label>Member Status <span class="note">Dapat juga membuat member</span></label>
                <select id="memberStatus" name="is_member">
                    <option value="0">NON MEMBER</option>
                    <option value="1">MEMBER</option>
                </select>
            </div>

            {{-- No Telepon (Hanya muncul jika pilih MEMBER) --}}
            <div class="input-group" id="phoneField" style="display:none;">
                <label>No Telepon <span class="note">(Cek status member)</span></label>
                <input type="text" id="phoneInput" name="telephone" placeholder="Masukkan nomor HP..." autocomplete="off">
                
                {{-- Box Pilihan Member Jika Terdaftar --}}
                <div id="memberResult" style="display: none;">
                    <p style="margin: 0 0 10px 0; font-size: 12px; color: #555;">Member Terdaftar Ditemukan:</p>
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="radio" id="useMemberRadio" name="found_member_check" style="width: auto; margin-right: 10px;" checked>
                        <span id="foundMemberName" style="font-weight: bold; color: #7b0000;"></span>
                    </label>
                </div>
            </div>

            {{-- Nama Pelanggan (Hanya muncul jika No HP BELUM terdaftar) --}}
            <div class="input-group" id="customerField" style="display:none;">
                <label>Nama Pelanggan <span class="note">(Daftar Member Baru)</span></label>
                <input type="text" id="customerInput" name="customer_name" placeholder="Masukkan nama untuk daftar member baru...">
            </div>

            <div class="input-group">
                <label>Total Bayar</label>
                {{-- Input untuk tampilan user --}}
                <input type="text" id="payDisplay" placeholder="Masukkan jumlah bayar..." required>
                
                {{-- Input hidden untuk mengirim data asli ke Controller --}}
                <input type="hidden" id="payInput" name="pay_amount">
                
                <div id="warning" class="warning">Jumlah bayar kurang</div>
            </div>
        </div>
    </div>

    <button type="submit" class="btn-submit">Pesan</button>
</form>

<script>
    let totalHarga = {{ $total }};
    const mainForm = document.getElementById('mainForm');
    const memberStatus = document.getElementById('memberStatus');
    const phoneField = document.getElementById('phoneField');
    const customerField = document.getElementById('customerField');
    const phoneInput = document.getElementById('phoneInput');
    const customerInput = document.getElementById('customerInput');
    const memberResult = document.getElementById('memberResult');
    const foundMemberName = document.getElementById('foundMemberName');
    
    // Input bayar baru
    const payDisplay = document.getElementById('payDisplay');
    const payInput = document.getElementById('payInput');
    const warning = document.getElementById('warning');

    // Fungsi untuk memformat angka menjadi titik ribuan
    const formatNumber = (num) => {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    };

    // 1. Logic Tampilkan Field Phone saat Status = MEMBER
    memberStatus.addEventListener('change', function () {
        if (this.value == "1") {
            phoneField.style.display = "block";
            customerField.style.display = "none";
        } else {
            phoneField.style.display = "none";
            customerField.style.display = "none";
            memberResult.style.display = "none";
            customerInput.value = "";
            phoneInput.value = "";
        }
    });

    // 2. AJAX Cari Member saat input HP
    phoneInput.addEventListener('input', function() {
        let phone = this.value;
        memberResult.style.display = "none";
        customerField.style.display = "none";
        customerInput.value = "";

        if (phone.length >= 10) {
            fetch(`/get-member-by-phone?phone=${phone}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        memberResult.style.display = "block";
                        foundMemberName.innerText = data.member.name;
                        customerInput.value = data.member.name;
                        customerField.style.display = "none";
                    } else {
                        memberResult.style.display = "none";
                        customerField.style.display = "block";
                        customerInput.value = ""; 
                    }
                })
                .catch(err => console.error("Error fetching member:", err));
        }
    });

    // 3. Validasi & Format Uang Bayar (Real-time)
    payDisplay.addEventListener('input', function () {
        // Ambil angka saja
        let rawValue = this.value.replace(/\D/g, '');
        
        // Simpan angka murni ke hidden input untuk dikirim ke server
        payInput.value = rawValue;

        // Tampilkan format titik ke user
        if (rawValue !== "") {
            this.value = formatNumber(rawValue);
        } else {
            this.value = "";
        }

        // Jalankan peringatan jika kurang
        let bayar = parseInt(rawValue) || 0;
        warning.style.display = (bayar < totalHarga) ? "block" : "none";
    });

    // 4. Submit Handler
    mainForm.addEventListener('submit', function (e) {
        let isMember = memberStatus.value;
        let bayar = parseInt(payInput.value) || 0; // Menggunakan payInput (angka murni)

        if (bayar < totalHarga) {
            e.preventDefault();
            alert('Uang pembayaran kurang!');
            return;
        }

        if (isMember == "1") {
            this.action = "{{ url('/transaction/data') }}"; 
        } else {
            this.action = "{{ route('transaction.store') }}";
        }
    });
</script>
@endsection