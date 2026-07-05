<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-6">
        <?= form_open('buy', 'class="row g-3"') ?>

        <?= form_hidden('username', session()->get('username')) ?>

        <?= form_input([
            'type' => 'hidden', 
            'name' => 'total_harga', 
            'id' => 'total_harga']) ?>

        <div class="col-12">
            <?= form_label('Nama', 'nama', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'     => 'nama',
                'id'       => 'nama',
                'class'    => 'form-control',
                'value'    => session()->get('username'),
                'readonly' => true]) ?>
        </div>

        <div class="col-12">
            <?= form_label('Alamat', 'alamat', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'  => 'alamat',
                'id'    => 'alamat',
                'class' => 'form-control']) ?>
        </div> 

        <div class="col-12"> 
            <?= form_label('Kelurahan', 'kelurahan', ['class' => 'form-label']) ?>
            <?= form_dropdown('kelurahan', [], '', ['id' => 'kelurahan', 'class' => 'form-control']) ?>
        </div>
        
        <div class="col-12"> 
            <?= form_label('Layanan', 'layanan', ['class' => 'form-label']) ?> 
            <?= form_dropdown('layanan', [], '', ['id' => 'layanan', 'class' => 'form-control']) ?>
        </div>

        <div class="col-12">
            <?= form_label('Ongkir', 'ongkir', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'     => 'ongkir',
                'id'       => 'ongkir',
                'class'    => 'form-control',
                'readonly' => true]) ?>
        </div>

        <div class="col-12">
            <?= form_label('Kode Kupon', 'kupon_code', ['class' => 'form-label']) ?>
            <?= form_input([
                'name' => 'kupon_code',
                'id' => 'kupon_code',
                'class' => 'form-control',
                'placeholder' => 'HEMAT atau SUPER'
            ]) ?>

    <small class="text-success">
        Kupon tersedia :
        HEMAT (15%) |
        SUPER (20%)
    </small>
</div>

        <div class="col-12">
            <?= form_submit(
                'submit',
                'Buat Pesanan',
                ['class' => 'btn btn-primary']) ?>
        </div>

        <?= form_close() ?> 
    </div>
    <div class="col-lg-6">
       <table class="table">
        <thead>
            <tr>
                <th scope="col">Nama</th>
                <th scope="col">Harga</th>
                <th scope="col">Jumlah</th>
                <th scope="col">Sub Total</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (!empty($items)) :
                foreach ($items as $index => $item) :
            ?>
                    <tr>
                        <td><?= $item['name'] ?></td>
                        <td><?= number_to_currency($item['price'], 'IDR') ?></td>
                        <td><?= $item['qty'] ?></td>
                        <td><?= number_to_currency($item['price'] * $item['qty'], 'IDR') ?></td>
                    </tr>
            <?php
                endforeach;
            endif;
            ?>
            <tr>
    <td colspan="2"></td>
    <td>Subtotal</td>
    <td><?= number_to_currency($total, 'IDR') ?></td>
</tr>

<tr>
    <td colspan="2"></td>
    <td>Diskon Kupon</td>
    <td class="text-danger">
    <span id="diskonKupon">
        <?= number_to_currency($diskonKupon,'IDR') ?>
    </span>
</td>
</tr>

<tr>
    <td colspan="2"></td>
    <td>Biaya Admin</td>
    <td>
    <span id="biayaAdmin">
        <?= number_to_currency($biayaAdmin,'IDR') ?>
    </span>
</td>
</tr>

<tr>
    <td colspan="2"></td>
    <td>Cashback</td>
    <td class="text-success">
    <span id="cashback">
        <?= number_to_currency($cashback,'IDR') ?>
    </span>
</td>
</tr>

<tr>
    <td colspan="2"></td>
    <td>Subtotal</td>
    <td>
        <span id="subtotal">
            <?= number_to_currency($subtotal,'IDR') ?>
        </span>
    </td>
</tr>

<tr>
    <td colspan="2"></td>
    <th>Grand Total</th>
    <th>
        <span id="total">
            <?= number_to_currency($subtotal,'IDR') ?>
        </span>
    </th>
</tr>
        </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script>
$(document).ready(function() {
    let harga = <?= $total ?>;
    let ongkir = 0;
    let subtotal = <?= $subtotal ?>;
    hitungTotal();

    function hitungTotal(){

let totalAkhir = subtotal + ongkir;

$("#ongkir").val(ongkir);

$("#total").text(
    "IDR " + Math.round(totalAkhir).toLocaleString('id-ID')
);

$("#total_harga").val(Math.round(totalAkhir));

}

	$('#kelurahan').select2({
	    placeholder: 'Cari daerah tujuan',
	    minimumInputLength: 3,
        ajax: {
            url: '<?= site_url('ajax/destinations') ?>',
            dataType: 'json',
            delay: 300,
            data: function(params) {
                return {
                    q: params.term
                };
            },
            processResults: function(data) {
                return data;
            },
            cache: true
        } 
	});

    $("#kelurahan").on('change', function () {
    let id_kelurahan = $(this).val();

    $("#layanan").empty();
    ongkir = 0;
    hitungTotal(); 

        $.ajax({
            url: "<?= site_url('ajax/costs') ?>", 
            dataType: "json",
            data: {
                destination: id_kelurahan
            },
            success: function (data) { 
                data.forEach(function (item) {
                    $("#layanan").append(
                        $('<option>', {
                            value: item.cost,
                            text: `${item.description} (${item.service}) : estimasi ${item.etd}`
                        })
                    );
                });
            }
        });
    });

    $("#layanan").on('change', function() {
    ongkir = parseInt($(this).val());
    hitungTotal();
    }); 
    $("#kupon_code").on("keyup", function(){

let kupon = $(this).val().toUpperCase();

let diskon = 0;

if(kupon=="HEMAT"){
    diskon = harga * 0.15;
}

if(kupon=="SUPER"){
    diskon = harga * 0.20;
}

let admin = (harga <= 20000000)
    ? harga * 0.005
    : harga * 0.0075;

let cashback = (harga > 10000000)
    ? harga * 0.02
    : 0;

    subtotal = harga - diskon + admin;

$("#subtotal").text(
    "IDR " + Math.round(subtotal).toLocaleString('id-ID')
);

$("#diskonKupon").text(
    "IDR " + Math.round(diskon).toLocaleString('id-ID')
);

$("#biayaAdmin").text(
    "IDR " + Math.round(admin).toLocaleString('id-ID')
);

$("#cashback").text(
    "IDR " + Math.round(cashback).toLocaleString('id-ID')
);

$("#subtotal").text(
    "IDR " + Math.round(subtotal).toLocaleString('id-ID')
);

hitungTotal();
});
});
</script>
<?= $this->endSection() ?>