<style>
  @media (max-width: 998px){
    .productListpos {
        position: absolute;
        display: block;
        background: #e3e3e3;
        z-index: 9;
        margin-top: 0px !important;
        text-align: left !important;
        font-size: 12px !important;
        max-width: 100% !important;
    }

    .list-group-item {
        position: relative;
        display: block;
        padding: 0.45rem 1.25rem;
        background-color: #fff;
        border: 1px solid rgba(0,0,0,.125);
        height: 27px;
        border: none;
        border-bottom: 1px solid #e3e3e3;
    }
  }
  .productListpos{
      position: absolute;
      display: block;
      background: #e3e3e3;
      z-index: 9;
      margin-top: 0px;
      width:100%;
  }
  .qty_update{
    border: 1px solid #cecece;
    padding: 0px 5px;
    height: auto;
    border: 1px solid #4094d0;
  }
  .input-group-text{
    font-weight:bold;
  }
  .input-group{
    margin-bottom:3px;
  }
  .ps-product__content{
    padding-right:0px !important;
  }
  .list-group-item {
    border: 1px solid rgb(0 0 0 / 46%);
}
</style>

<style>
input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

.number-input {
  display: flex;
}

input {
  width: 40px;
  border: solid 1px lightgrey;
  border-radius: 0;
  text-align: center
}

.form-control:disabled, .form-control[readonly] {
    background-color: #f4f4f4;
    opacity: 1;
    color: #000;
    border: 1px solid #4094d0;
}

.spinner {
    border: solid 1px #4094d0;
    padding: 0px 8px;
    cursor: pointer;
    background: #4094d0;
    color: #fff;
}

.spinner:hover {
  background: #246899;
}

.spinner:first-child {
  border-radius: 3px 0 0 3px;
}

.spinner:last-child {
  border-radius: 0 3px 3px 0;
}

.ps-store-list .ps-section__search .form-group button {
    position: absolute;
    top: 50%;
    -webkit-transform: translateY(-50%);
    transform: translateY(-50%);
    right: 0px;
    left:0 !important;
    background-color: #4094d0;
    border: none;
    width:100px
}
</style>

<script type="text/javascript">
$(document).ready(function(){  
    $('.productsearchpos').keyup(function(){  
        var query = $(this).val();  
        if(query != ''){  
            $.ajax({  
                url   : '<?php echo site_url("app/cari"); ?>',
                method:"POST",  
                data:{query:query},  
                success:function(data){  
                    $('.productListpos').fadeIn();  
                    $('.productListpos').html(data);  
                }  
            });  
        }  
    });  
    $(document).on('click', '.list-group-item', function(){  
        $('.productsearchpos').val($(this).text());  
        $('.productListpos').fadeOut();  
    });  
});  

function replaceNum(number) {
    let text = number.toString();
    let hasil = text.replace(/,/g, '');
    let hasil1 = hasil.replace(/\./g, '');
    return hasil1;
}

function toDuitPos(number) {
    var number = number.toString(),
        duit = number.split('.')[0],
        duit = duit.split('').reverse().join('')
        .replace(/(\d{3}(?!$))/g, '$1,')
        .split('').reverse().join('');
    return '- ' + duit;
}

$(document).ready(function(){ 
		$('#bayar').keyup(function() {
			let total = $("#f").text();
			let bayar = $("#bayar").val();
              let increased = (replaceNum(bayar)-replaceNum(total));
            //   console.log(increased);
              if(isNaN(increased) || increased <= 0) {
                $("#sisa").val('0');
              }else{
                $("#sisa").val(toDuitPos(replaceNum(increased)));
              }
            

            if(isNaN(increased) || increased >= 0) {
                $("#oksimpan").show();
                $("#oksimpanx").hide();
            }else{
                $("#oksimpanx").show();
                $("#oksimpan").hide();
            }
            
		});
});
</script>

<?php 
$proses = '<i class="text-danger">Pending</i>'; 
?>
<div class="ps-breadcrumb">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="index.html">Home</a></li>
            <li><a href="<?php echo base_url()."produk"; ?>">Produk </a></li>
            <li><?php echo $title; ?></li>
        </ul>
    </div>
</div>

<div class="ps-section--shopping ps-shopping-cart">
<div class="container">

<?php 
  echo $this->session->flashdata('message'); 
  $this->session->unset_userdata('message');
  $kolom1 = '8';
  $kolom2 = '4';
  //echo $this->session->idpx;
?>

<div class="ps-section__content refreshx">
<div class="row">

<?php 
  echo "<div style='padding-top:0px' class='ps-store-list col-xl-$kolom1 col-lg-$kolom1 col-md-12 col-sm-12 col-12'>";
        $i = 1;
        $penjualx = $this->db->query("SELECT a.*, e.nama_reseller, c.nama_kota, e.id_reseller 
                      FROM `rb_penjualan_temp` a JOIN rb_produk b ON a.id_produk=b.id_produk 
                      JOIN rb_reseller e ON b.id_reseller=e.id_reseller
                      JOIN rb_kota c ON e.kota_id=c.kota_id  where a.session='".$this->session->idpx."' GROUP BY e.id_reseller");
        if ($this->session->idpx==''){
          echo "<p class='d-none d-sm-block' style='font-size:17px'><b>Hai, Selamat datang di halaman Transaksi Kasir!</b> <br>
          Silahkan memilih type transaksi. Anda juga bisa bertransaksi dengan pembeli/konsumen Umum yang tidak terdaftar pada system shariaofficial.com dengan Klik tombol dibawah ini.</p><br>
              <center>
              <div class='ps-section__search row'>
                  <div class='col-md-12'>
                      <div class='form-group'>
                        <a style='width:190px; background-color: green;' class='ps-btn' data-toggle='modal' data-target='#Modal_trx' href='#'><center><span class='fa fa-user'></span> Transaksi Anggota</center></a>
                        <a style='width:190px; background-color: #747474;' class='ps-btn' href='".base_url()."app/pos?akun=umum' onclick=\"return confirm('Apa anda yakin untuk transaksi dengan Konsumen UMUM?')\"><center><span class='fa fa-user-secret'></span> Transaksi Umum</center></a>
                      </div>
                  </div>
              </div>
              <br><br>
              </center>
              <br><br>";
        }

        if ($this->session->idpx!=''){
          $cekk = $this->db->query("SELECT jenis_produk FROM rb_penjualan_temp a JOIN rb_produk b ON a.id_produk=b.id_produk where a.session='".$this->session->idpx."' GROUP BY b.jenis_produk")->row_array();
          $kon = $this->db->query("SELECT * FROM rb_konsumen where id_konsumen='".$this->session->idpx."'")->row_array();
          if ($this->session->sesi_alamatx=='' OR $this->session->sesi_alamatx=='0'){
            $alamat = $this->db->query("SELECT '(Alamat Utama)' as 'alamat_utama', 0 as 'idl', z.nama_lengkap, z.no_hp, z.alamat_lengkap, z.kordinat_lokasi, a.subdistrict_id as kecamatan_id, a.subdistrict_name as kecamatan, b.city_name as kota, c.province_name as provinsi FROM `rb_konsumen` z LEFT JOIN `tb_ro_subdistricts` a ON z.kecamatan_id=a.subdistrict_id LEFT JOIN tb_ro_cities b ON z.kota_id=b.city_id LEFT JOIN tb_ro_provinces c ON z.provinsi_id=c.province_id where z.id_konsumen='".$this->session->idpx."'")->row_array();
          }else{
            $alamat = $this->db->query("SELECT '(Alamat Lainnya)' as 'alamat_utama', z.id_konsumen_alamat as idl, z.nama_lengkap, z.no_hp, z.alamat_lengkap, z.kordinat_lokasi, a.subdistrict_id as kecamatan_id, a.subdistrict_name as kecamatan, b.city_name as kota, c.province_name as provinsi FROM `rb_konsumen_alamat` z LEFT JOIN `tb_ro_subdistricts` a ON z.kecamatan_id=a.subdistrict_id LEFT JOIN tb_ro_cities b ON z.kota_id=b.city_id LEFT JOIN tb_ro_provinces c ON z.provinsi_id=c.province_id where z.id_konsumen_alamat='".$this->session->sesi_alamatx."'")->row_array();
          }

          echo "<div class='judulmu'>Data Pembeli</div>
            <div id='alamat_kirim' class='alert alert-success' style='margin:0px 15px 20px 15px; background:#fff'>
              <div class='lazy'>
                <div class='line1' style='width:50%'></div>
                <div class='line2' style='width:30%'></div>
                <div class='line3'></div>
              </div>
              <div id='show_alamat'></div>
              <a class='btn btn-default' style='background: #e3e3e3;' href='".base_url()."/app/pos?cancel'  onclick=\"return confirm('Yakin untuk Batalkan Transaksi ini?')\">Batalkan Transaksi</a>
            </div>


            <table class='table table-condensed table-striped'>
              <tr style='background-color:#fff'>
                <td></td>
                <input type='hidden' value='$row[id_penjualan_detail]' name='idpd'>
                <td><select name='aa' class='combobox form-control' id='produk' required autofocus>
                      <option value='' selected> Cari Barang </option>";
                      $barang = $this->db->query("SELECT * FROM rb_produk where id_reseller='".reseller($this->session->id_konsumen)."' ORDER BY nama_produk ASC");   
                      foreach ($barang->result_array() as $r){
                        if ($r['id_produk']==$row['id_produk']){
                          echo "<option value='$r[id_produk]' selected>$r[nama_produk] = ".stok($r['id_reseller'],$r['id_produk'])." $r[satuan]</option>";
                        }else{
                          echo "<option value='$r[id_produk]'>$r[nama_produk] = ".stok($r['id_reseller'],$r['id_produk'])." $r[satuan]</option>";
                        }
                      }
                    echo "</select></td>
                
                <td><input class='form-control' style='width:80px' type='number' name='dd' value='".($row['jumlah']==''?'1':$row['jumlah'])."' id='jumlah' required></td>
                <td style='width:40px'><button type='submit' name='submit' id='submit' class='btn btn-success' style='padding: 6px 10px !important'><span class='fa fa-check' style='font-size:24px' aria-hidden='true'></span></button></td>
              </tr>
        </table>
        
        <div id='show_produk'></div>";
        }

  echo "</div>";

  if ($this->session->idpx!=''){
  echo "<div class='col-xl-$kolom2 col-lg-$kolom2 col-md-12 col-sm-12 col-12'>
    <form action='".base_url()."app/selesai' method='POST'>
      <div class='ps-block--shopping-total'>
      <div class=''>
            <div id='show_tagihan'></div>
            <div class='refresh'></div>
      </div>
      </div>
      <button type='submit' id='oksimpan' name='selesai' style='padding:15px 0; font-size:16px; display:none' class='ps-btn ps-btn--fullwidth'>Selesai</button> 
      <a id='oksimpanx' href='#' style='padding:15px 0; font-size:16px; background-color: #d5d5d5; color:#000 !important;' class='ps-btn ps-btn--fullwidth'>Selesai</a>
    </form>
  </div>";
  }else{
    echo "<div class='col-xl-$kolom2 col-lg-$kolom2 col-md-12 col-sm-12 col-12'>
    <p class='d-none d-sm-block alert alert-info' style='font-size:17px'>5 Transaksi Terakhir</span>
    <table class='table table-striped'>
    <thead>
      <tr>
        <th>ID Pembeli</th>
        <th>Belanja</th>
        <th>Waktu</th>
      </tr>
    </thead>
    <tbody>";
    $no = 1;
    $record = $this->db->query("SELECT * FROM `rb_penjualan` a JOIN rb_konsumen b ON a.id_pembeli=b.id_konsumen where a.status_penjual='reseller' AND id_penjual='".reseller($this->session->id_konsumen)."' AND a.kurir='kasir' ORDER BY a.id_penjualan DESC LIMIT 5");
    foreach ($record->result_array() as $row){
      $total = $this->db->query("SELECT sum((a.harga_jual-a.diskon)*a.jumlah) as total, sum(a.fee_produk_end*a.jumlah) as fee_produk FROM `rb_penjualan_detail` a where a.id_penjualan='$row[id_penjualan]'")->row_array();
      echo "<tr><td><a href='".base_url()."t/$row[kode_transaksi]' title='$row[nama_lengkap]'>$row[username]</a></td>
              <td>Rp ".rupiah($total['total'])."</span></td>
              <td>".jam_tgl_indo($row['waktu_transaksi'])."</td>
              
          </tr>";
      $no++;
    }

  echo "</tbody>
</table>
          </div>";
  }

echo "</div>
</div>
</div>
</div>

<div class='modal fade' id='Modal_trx' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel' aria-hidden='true'>
        <div class='modal-dialog modal-dialog-centered' role='document'>
        <div class='modal-content'>
            <div class='modal-header'>
              <h5 class='modal-title' id='exampleModalLabel'>Transaksi Anggota</h5>
              <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                <span aria-hidden='true'>&times;</span>
              </button>
            </div>
            <div class='modal-body'>
                <center style='padding:30px 30px'>
                    ".form_open_multipart('app/pos')."
                    <p>Masukkan ID, atau No. Handphone untuk melanjutkan transaksi</p>
                    <input  type='text' name='akun' class='form-control' placeholder='ID, No.HP/WA + ENTER...' autocomplete='off' autofocus>    
                    <div><br>
                        <button type='submit' style='width:130px' type='submit' class='ps-btn'>Lanjut</button>
                        <button type='button' style='width:130px; border-left: 1px solid;' class='ps-btn ps-btn--outline' data-dismiss='modal'>Batal</button>
                    </div>
                    ".form_close()."
                </center>
            </div>
        </div>
        </div>
    </div>";


?>

<script type="text/javascript">
$(document).ready(function(){
$('#oksimpanx').click(function(){
  $('#Modal_Notif').modal('show');
  if ($('#bayar').val()=='0'){
    $('#error_notif').html("Anda belum mengisikan Nominal BAYAR.");
    $("#bayar").css("border", "1px solid red");
    $("#bayar").focus();
  }
});

show_alamat(); 
show_produk();
show_tagihan();
$('.lazy').hide();

function show_alamat(){
  $.ajax({
      type  : 'ajax',
      url   : '<?php echo site_url('app/alamat_terpilih'); ?>',
      method: 'POST',
      mode: 'cors',
      dataType : 'json',
      contentType: "application/json",
      success : function(data){
          var html = '';
          var i;
          //console.log(data);
          for(i=0; i<data.length; i++){
            html += '<div class="form-group row" style="margin-bottom:5px"><div class="col-sm-12">'+
                    '<b>'+data[i].nama_lengkap+'</b> <small>'+data[i].alamat_utama+'</small></div></div>'+

                    '<div class="form-group row" style="margin-bottom:5px"><div class="col-sm-12">'+
                    ''+data[i].no_hp+'</div></div>'+

                    '<div class="form-group row" style="margin-bottom:5px"><div class="col-sm-12" style="color:#8a8a8a">'+
                    ''+data[i].alamat_lengkap+' ('+data[i].kordinat_lokasi+')<br>'+ 
                    ''+data[i].kecamatan+', '+data[i].kota+', '+data[i].provinsi+'</div></div>';
          }
          $('#show_alamat').html(html);
      },
      complete: function(){
        $('.lazy').hide();
      }
  });
}

function show_tagihan(){
  $.ajax({
      type  : 'ajax',
      url   : '<?php echo site_url('app/show_tagihan'); ?>',
      method: 'POST',
      mode: 'cors',
      dataType : 'json',
      contentType: "application/json",
      success : function(data){
          var html = '';
          var i;
          
          for(i=0; i<data.length; i++){
            if (data[i].total==null){
              html += '<p class="alert alert-info" style="font-size:17px">Cara Mulai Transaksi</p>'+
                      '<ol>'+
                      '<li>1. Pastikan Data Pembeli sudah benar</li>'+
                      '<li>2. Pilih Produk pada Kolom Cari Barang</li>'+
                      '<li>3. Tentukan Jenis dan Jumlah</li>'+
                      '<li>4. Klik Tombol Hijau dengan Icon Checklish</li>'+
                      '<li>5. Jika sudah, masukkan nominal bayar</li>'+
                      '<li>6. Klik Tombol Selesai..</li>'+
                      '</ol>';
            }else{
              html += '<div class="ps-block__header">'+ 
                        '<p style="margin-bottom:0px"><b>Status<span> <i class="text-danger">Pending</i></span></b></p><hr>'+
                        '<p style="margin-bottom:0px">Berat <span>'+data[i].berat+' Gram</span></p>'+ 
                        '<p>Subtotal <span>'+rupiah(data[i].total)+'</span></p>'+ 
                      '</div>'+ 
                      '<div class="ps-block__content">'+ 
                        '<input type="hidden" id="belanja" value="'+data[i].total+'">'+ 
                        '<h3 style="font-size:20px; border-bottom: 1px dotted #cecece">Balanja <span id="f" style="display: inline-block; width: 150px; height: 1.1em; text-align: right">'+rupiah(data[i].total)+'</span></h3>'+ 
                      '</div>'+ 
                      '<div class="ps-block__content">'+ 
                        '<h3 style="font-size:20px; border-bottom: 1px dotted #cecece">Bayar <input type="text" id="bayar" class="formatNumber" style="height: 1.1em; text-align:right; border:1px dotted #cecece; width:150px; float:right" value="0" required></h3>'+ 
                      '</div>'+ 
                      '<div class="ps-block__content">'+ 
                        '<h3 style="font-size:20px; border-bottom: 1px dotted #cecece">Kembali. <input type="text" id="sisa" style="height: 1.1em; text-align:right; border:1px dotted #cecece; width:150px; float:right" value="0"></h3>'+ 
                      '</div><br>';
              }
          }

          

          $('#show_tagihan').html(html);
          $(".refresh").hide().load(" .refresh").fadeIn();
      },
      complete: function(){
        $('.lazy').hide();
      }
  });
}

function show_produk(){
  $.ajax({
      type  : 'ajax',
      url   : '<?php echo site_url('app/show_produk'); ?>',
      method: 'POST',
      mode: 'cors',
      dataType : 'json',
      contentType: "application/json",
      success : function(data){
          var html = '';
          var i;
          html += '<table class="table table-condensed table-striped tablex">'+ 
          '<thead>'+ 
              '<tr>'+ 
                '<th style="width:40px">No</th>'+ 
                '<th>Produk</th>'+ 
                '<th width="120px">Harga Jual</th>'+ 
                '<th width="80px"></th>'+ 
                '<th width="100px">Jumlah</th>'+ 
                '<th width="40px"></th>'+ 
              '</tr>'+ 
            '</thead>';
          '<tbody>';
          for(i=0; i<data.length; i++){
            if (data[i].keterangan_order.includes('*')){
              var satuanx = 'Per-Dus';
              var catatan = '<div><small><i><b style="color:red">Keterangan</b> : '+data[i].keterangan_order+'</i></small></div>';
            }else{
              var satuanx = data[i].satuan;
              var catatan = '';
            }
            html += '<tr><td>'+(i+1)+'</td>'+ 
                      '<td style="line-height:15px"><a target="_BLANK" href="<?= base_url(); ?>members/edit_produk/'+data[i].id_produk+'">'+data[i].nama_produk+'</a>'+catatan+'</td>'+ 
                      '<td>'+rupiah(data[i].harga_jual_diskon)+'</td>'+ 
                      '<td>'+satuanx+'</td>'+ 
                      '<td>'+ 
                      '<div class="form-row"><div class="input-group" style="margin-bottom:0px"><span class="spinner decrement" data-id_penjualan_detail="'+data[i].id_penjualan_detail+'">-</span>'+ 
                      '<input type="number" class="qty qty_update form-control" min="1" value="'+data[i].jumlah+'" id="qty'+data[i].id_penjualan_detail+'" data-id_penjualan_detail="'+data[i].id_penjualan_detail+'" autocomplete=off>'+ 
                      '<span class="spinner increment" data-id_penjualan_detail="'+data[i].id_penjualan_detail+'">+</span></div></div>'+ 
                      '</td>'+ 
                      '<td>'+ 
                        '<a class="btn btn-danger btn-xs delete_produk" href="javascript:void(0)" data-id_penjualan_detail="'+data[i].id_penjualan_detail+'" style="padding: 0px 10px !important"><span class="fa fa-remove"></span></a>'+ 
                      '</td>'+ 
                    '</tr>';
          }
          html += '</table></tbody>';
          $('#show_produk').html(html);
      },
      complete: function(){
        $('.lazy').hide();
      }
  });
}
  

$(document).on('keyup', '.qty', function(){
  var id = $(this).data('id_penjualan_detail');
  var qtyy = $('#qty'+id).val();
  var qty = parseInt(qtyy);
  $.ajax({
    type: "POST",
    url: "<?php echo site_url('produk/qty_produk')?>",                   
    data:{id:id,qty:qty},     
    dataType : 'json',            
    success: function (data) {
      if (data.value=='0'){
        $('#Modal_Notif').modal('show');
        $('#error_notif').html(data.pesan);
        show_produk(); 
      }else{
		show_tagihan();
      }
    }
  });
});
  

$(document).on('click', '.increment', function(){
    var id = $(this).data('id_penjualan_detail');
    var qtyy = $('#qty' + id).val();
    $('#qty' + id).val(parseInt(qtyy)+1); 
    var qty = parseInt(qtyy)+1;
    $.ajax({
      type: "POST",
      url: "<?php echo site_url('produk/qty_produk') ?>",
      data: {
        id: id,
        qty: qty
      },
      dataType: 'json',
      success: function(data) {
        if (data.value == '0') {
          $('#Modal_Notif').modal('show');
          $('#error_notif').html(data.pesan);
          show_produk(); 
        } else {
          show_tagihan();
        }
      }
    });
});

$(document).on('click', '.decrement', function(){
	  var id = $(this).data('id_penjualan_detail');
    var qtyy = $('#qty' + id).val();
    $('#qty' + id).val(parseInt(qtyy)-1); 
    var qty = parseInt(qtyy)-1;
    $.ajax({
      type: "POST",
      url: "<?php echo site_url('produk/qty_produk') ?>",
      data: {
        id: id,
        qty: qty
      },
      dataType: 'json',
      success: function(data) {
        if (data.value == '0') {
          $('#Modal_Notif').modal('show');
          $('#error_notif').html(data.pesan);
          show_produk(); 
        } else {
          show_tagihan();
        }
      }
    });
});


$('#submit').on('click',function(){
    var produk = $('#produk').val();
    var jumlah = $('#jumlah').val();
    $.ajax({
      type : "POST",
      url  : "<?php echo site_url('app/add_produk')?>",
      dataType : "JSON",
      data : {produk:produk, jumlah:jumlah},
      success: function(data){
        console.log(data);
        if (data != true) {
          $('#Modal_Notif').modal('show');
          $('#error_notif').html(data);
        }
      },
      complete: function(){
        show_produk(); 
        show_tagihan();

        $('.lazy').hide();
        $('#produk').prop('selectedIndex',0);
        $('#jumlah').val("1");
      }
    });
    return false;
});

$(document).on('click', '.delete_produk', function(){
	var id = $(this).data('id_penjualan_detail');
	$.ajax({
		type: 'POST',
		url: "<?php echo site_url('app/delete_produk')?>",
		data: {id:id},			
		success: function(response) {				
			show_produk();
      show_tagihan();
		}
	});
});

$(document).on('keyup', '#bayar', function(){
  let total = $("#f").text();
  let bayar = $("#bayar").val();
  let increased = (replaceNum(bayar)-replaceNum(total));
//   console.log(increased);
  if(isNaN(increased) || increased <= 0) {
    $("#sisa").val('0');
  }else{
    $("#sisa").val(toDuitPos(replaceNum(increased)));
  }

  if(isNaN(increased) || increased >= 0) {
      $("#oksimpan").show();
      $("#oksimpanx").hide();
  }else{
      $("#oksimpanx").show();
      $("#oksimpan").hide();
  }
});

$(document).on('keyup', '.formatNumber', function(){
    var n = parseInt($(this).val().replace(/\D/g, ''), 10);
    n = +n || 0;
    $(this).val(n.toLocaleString());
});


function rupiah(angka, prefix) {
  var number_string = angka.replace(/[^,\d]/g, "").toString(),
    split = number_string.split(","),
    sisa = split[0].length % 3,
    rupiah = split[0].substr(0, sisa),
    ribuan = split[0].substr(sisa).match(/\d{3}/gi);

  // tambahkan titik jika yang di input sudah menjadi angka ribuan
  if (ribuan) {
    separator = sisa ? "," : "";
    rupiah += separator + ribuan.join(".");
  }

  rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
  return prefix == undefined ? rupiah : rupiah ? "Rp. " + rupiah : "";
}

});
</script> 