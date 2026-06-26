<?php
/*
-- ---------------------------------------------------------------
-- TAJALAPAK MARKETPLACE PRO MULTI BUYER MULTI SELLER + SUPPORT RESELLER SYSTEM
-- CREATED BY : ROBBY PRIHANDAYA (0812-6777-1344)
-- COPYRIGHT  : Copyright (c) 2018 - 2021, PHPMU.COM. (https://phpmu.com/)
-- LICENSE    : Commercial Software, (Hanya untuk 1 domain)
-- CREATED ON : 2019-03-26
-- UPDATED ON : 2023-10-01
-- ---------------------------------------------------------------
*/
defined('BASEPATH') OR exit('No direct script access allowed');
class App extends CI_Controller {
	function cari(){
		$keyword = $this->input->post('query');
		if (trim($keyword)!=''){
			$pencarian = $this->db->query("SELECT * FROM rb_produk WHERE id_reseller='".reseller($this->session->id_konsumen)."' AND aktif='Y' AND nama_produk LIKE '%$keyword%' ORDER BY RAND() DESC LIMIT 5");
			if($pencarian->num_rows()>0){
				echo '<div id="myInputautocomplete-list" class="autocomplete-items list-group text-left">';
				foreach ($pencarian->result_array() as $row) {
					$output .= '<div class="list-group-item list-group-item-action"><b>'.$row["id_produk"].'</b> = '.$row["nama_produk"].' = <span style="color:blue">('.stok(reseller($this->session->id_konsumen),$row["id_produk"]).' '.$row["satuan"].')</span></div>';
				}
				echo "</div>";
			}
		}
		echo $output;
	}

	function pos(){
		cek_session_members();
		if (isset($_GET['cancel'])){
			$this->db->query("DELETE FROM rb_penjualan_temp where session='".$this->session->idpx."'");
			$this->session->unset_userdata('idpx');
			$this->session->unset_userdata('sesi_alamatx');
			redirect('app/pos');
		}

		if ($this->session->idpx==''){
			if ($this->input->post('akun')!=''){
				$cek_username = $this->db->query("SELECT id_konsumen FROM rb_konsumen where username='".cetak($this->input->post('akun'))."' OR no_hp='".cetak($this->input->post('akun'))."'");
				if ($cek_username->num_rows()==1){
					$cu = $cek_username->row_array();
					$idp_transaksi = $cu['id_konsumen'].'.'.date('YmdHis');
					$this->session->set_userdata(array('idp'=>$this->session->id_konsumen,'idpx'=>$idp_transaksi));
				}else{
					echo $this->session->set_flashdata('message', '<div class="alert alert-danger">Maaf Akun tidak ditemukan...</div>');
					redirect('app/pos');
				}
			}
			
			if ($this->input->get('akun')!=''){
				$cek_username = $this->db->query("SELECT id_konsumen FROM rb_konsumen where username='".cetak($this->input->get('akun'))."' OR no_hp='".cetak($this->input->get('akun'))."' OR email='".cetak($this->input->get('akun'))."'");
				if ($cek_username->num_rows()==1){
					$cu = $cek_username->row_array();
					$idp_transaksi = $cu['id_konsumen'].'.'.date('YmdHis');
					$this->session->set_userdata(array('idp'=>$this->session->id_konsumen,'idpx'=>$idp_transaksi));
				}else{
					echo $this->session->set_flashdata('message', '<div class="alert alert-danger">Maaf Akun tidak ditemukan...</div>');
					redirect('app/pos');
				}
			}
			
		}else{
			$idp_transaksi = $this->session->idpx;
		}

		if (isset($_GET['del'])){
			$this->db->query("DELETE FROM rb_penjualan_temp where id_penjualan_detail='".cetak($this->input->get('del'))."' AND session='".$idp_transaksi."'");
			redirect('app/pos');
		}

		$ref = $this->model_app->view_where('rb_setting',array('id_setting'=>'1'))->row_array();
		$fv = explode('|',$ref['keterangan']);

		$id_reseller = reseller($this->session->id_konsumen);
		if ($this->input->post('id')!=''){
		    if (count(explode(' = ',$this->input->post('id')))>1){
		        $id_produk_cari = explode(' = ',$this->input->post('id'))[0];
		    }else{
			    $id_produk_cari   = ($this->input->post('id'));
		    }
		}else{
			$id_produk_cari   = ($this->input->get('id'));
		}

		if ($id_produk_cari!=''){
			$queryx = $this->db->query("SELECT * FROM rb_produk where id_reseller='$id_reseller' AND id_produk='$id_produk_cari' AND aktif='Y'");
			$cek_minimum = $queryx->row_array();
			if ($cek_minimum['minimum']<=cetak($this->input->post('qty'))){
				$qty = $this->input->post('qty');
			}else{
				if ($cek_minimum['minimum']>1){
					echo $this->session->set_flashdata('message', '<div class="alert alert-info"><center><b>PENTING</b> - Minimal Order untuk <b>'.$cek_minimum['nama_produk'].'</b> adalah '.$cek_minimum['minimum'].' '.$cek_minimum['satuan'].'</center></div>');
				}
				$qty = $cek_minimum['minimum'];
			}

			$id_produk   = $cek_minimum['id_produk'];
			$stok = stok($id_reseller,$id_produk);

			$query_produk = $this->model_app->view_where('rb_produk',array('id_produk'=>$id_produk,'id_reseller'=>$id_reseller,'aktif'=>'Y'));
			if ($query_produk->num_rows()<=0){
				if ($queryx->num_rows()<=0 OR $queryx->num_rows()>1){
					echo $this->session->set_flashdata('message', "<div class='alert alert-danger'><b>GAGAL</b> - Produk Tidak ditemukan...</div>");
					redirect('app/pos');
				}
			}

			$harga = $query_produk->row_array();
			$cek_keranjang = $this->db->query("SELECT a.session, b.jenis_produk FROM `rb_penjualan_temp` a JOIN rb_produk b ON a.id_produk=b.id_produk where a.session='".$idp_transaksi."' AND b.jenis_produk!='$harga[jenis_produk]'");
			if ($cek_keranjang->num_rows()<=0){
				if ($stok < $qty){
					$produk = $this->model_app->edit('rb_produk',array('id_produk'=>$id_produk))->row_array();
					$produk_cek = filter($produk['nama_produk']);
					echo "<script>window.alert('Stok untuk Produk ini telah habis!');
									window.location=('".base_url()."app/pos')</script>";
				}else{
						$var1 = cetak($this->input->post('variasi_1'));
						$var2 = cetak($this->input->post('variasi_2'));
						$var3 = cetak($this->input->post('variasi_3'));
						$variasi_nominal = cetak($this->input->post('warnax')+$this->input->post('ukuranx')+$this->input->post('lainnyax'));

						if (cetak($this->input->post('id_level'))!='0'){
							$level = $this->model_app->view_where('rb_produk_level',array('id_produk'=>$id_produk,'id_level'=>cetak($this->input->post('id_level'))))->row_array();
							$harga_level = ($level['harga_level']/$level['qty_level'])+$variasi_nominal;
							$cek = $this->model_app->view_where('rb_penjualan_temp',array('session'=>$idp_transaksi,'id_produk'=>$id_produk,'id_level'=>cetak($this->input->post('id_level')),'harga_jual'=>$harga_level))->num_rows();
						}else{
							$cek = $this->model_app->view_where('rb_penjualan_temp',array('session'=>$idp_transaksi,'id_produk'=>$id_produk,'id_level'=>cetak($this->input->post('id_level'))))->num_rows();
						}

						$cek_sell = $this->db->query("SELECT id_reseller FROM rb_produk where id_produk='$id_produk'")->row_array();
						if ($cek_sell['id_reseller']=='0'){
							if (explode('.',$this->session->idpx)[0]=='54'){ // Transaksi ke Umum (ID Konsumen UMUM)
								$harga_set = 'trx_umum_pusat';
								$diskon_set = 100-config($harga_set);
							}else{
								$harga_set = 'trx_'.(konsumen_data('level',explode('.',$this->session->idpx)[0])==''?'umum':konsumen_data('level',explode('.',$this->session->idpx)[0])).'_pusat';
								$diskon_set = 100-config($harga_set);
							}
						}else{ 
							if (explode('.',$this->session->idpx)[0]=='54'){ // Transaksi ke Umum (ID Konsumen UMUM)
								$harga_set = 'trx_umum_'.konsumen_data('level',konsumen($cek_sell['id_reseller']));
								$diskon_set = 100-config($harga_set);
							}else{
								$harga_set = 'trx_'.(konsumen_data('level',explode('.',$this->session->idpx)[0])==''?'umum':konsumen_data('level',explode('.',$this->session->idpx)[0])).'_'.konsumen_data('level',konsumen($cek_sell['id_reseller']));
								$diskon_set = 100-config($harga_set);
							}

						}

						if ($cek >=1){
							if (cetak($this->input->post('id_level'))!='0'){
								$this->db->query("UPDATE rb_penjualan_temp SET jumlah=jumlah+$qty where session='".$idp_transaksi."' AND id_produk='$id_produk' AND id_level='".cetak($this->input->post('id_level'))."' AND harga_jual='$harga_level'");
							}else{
								$this->db->query("UPDATE rb_penjualan_temp SET jumlah=jumlah+$qty where session='".$idp_transaksi."' AND id_produk='$id_produk' AND id_level='".cetak($this->input->post('id_level'))."'");
							}
						}else{
							$harga = $this->model_app->view_where('rb_produk',array('id_produk'=>$id_produk))->row_array();
							$disk = $this->model_app->edit('rb_produk_diskon',array('id_produk'=>$id_produk,'id_reseller'=>$id_reseller))->row_array();
							
							$keterangan_order = ($var1 != '' ? $var1.'; ' : '').($var2 != '' ? $var2.'; ' : '').($var3 != '' ? $var3.'; ' : '');

							if (cetak($this->input->post('group'))!=''){
								$cgroup = $this->db->query("SELECT * FROM rb_produk_group where id_produk='$id_produk' AND id_group='".cetak($this->input->post('group'))."'");
								if ($cgroup->num_rows()>=1){
									$cg = $cgroup->row_array();
									$harga_konsumen = $cg['harga_group'];
									$diskon = 0;
									if ($this->session->group_sesi==''){
										if (cetak($this->input->post('kgroup'))!=''){
											$this->session->set_userdata(array('group_sesi'=>cetak($this->input->post('kgroup'))));
										}else{
											$this->session->set_userdata(array('group_sesi'=>$cg['id_group'].'.'.$cg['jumlah_group'].'.'.date('His')));
										}
									}
								}else{
									if ($disk['diskon']==''){ $diskon = 0; }else{ $diskon = $disk['diskon']; }
										$harga_konsumen = $harga['harga_konsumen'];
								}
							}else{
								if ($disk['diskon']==''){ $diskon = 0; }else{ $diskon = $disk['diskon']; }
								$harga_konsumen = $harga['harga_konsumen'];
							}

							if ((int)$diskon_set>0){
								$harga_diskon_khusus = ($harga_konsumen+$variasi_nominal)-($diskon_set/100*($harga_konsumen+$variasi_nominal));
							}else{
								$harga_diskon_khusus = (($harga_konsumen+$variasi_nominal)+(abs($diskon_set)/100*($harga_konsumen+$variasi_nominal)));
							}

							$data = array('session'=>$idp_transaksi,
										'id_produk'=>$id_produk,
										'jumlah'=>$qty,
										'diskon'=>$diskon,
										'harga_jual'=>$harga_diskon_khusus,
										'satuan'=>$harga['satuan'],
										'keterangan_order'=>$keterangan_order,
										'waktu_order'=>date('Y-m-d H:i:s'));
							$this->model_app->insert('rb_penjualan_temp',$data);
						}

						$ref = $this->model_app->view_where('rb_setting',array('id_setting'=>'1'))->row_array();
						$fv = explode('|',$ref['keterangan']);

					redirect('app/pos?x='.$diskon_set);
				}
			}else{
				$prd = $this->db->query("SELECT * FROM rb_produk where id_produk='$id_produk'")->row_array();
				echo $this->session->set_flashdata('message', '<div class="alert alert-danger"><center>Produk Digital dan Fisik tidak bisa disatukan dalam 1 keranjang.</center></div>');
				redirect('app/pos');
			}
		}else{
			if ($idp_transaksi != ''){
				$data['rows'] = $this->model_app->edit('rb_reseller',array('id_reseller'=>$this->session->reseller))->row_array();
				$data['total'] = $this->db->query("SELECT sum((a.harga_jual-a.diskon)*a.jumlah) as total, sum(b.berat*a.jumlah) as total_berat FROM `rb_penjualan_temp` a JOIN rb_produk b ON a.id_produk=b.id_produk where a.session='".$idp_transaksi."' AND a.checked='Y'")->row_array();
				$data['record'] = $this->db->query("SELECT a.*, b.*, c.nama_reseller FROM rb_penjualan_temp a JOIN rb_produk b ON a.id_produk=b.id_produk JOIN rb_reseller c ON b.id_reseller=c.id_reseller where a.session='".$idp_transaksi."' ORDER BY id_penjualan_detail ASC");
				$this->model_app->view_join_where('rb_penjualan_temp','rb_produk','id_produk',array('session'=>$idp_transaksi),'id_penjualan_detail','ASC');
			}
				$data['title'] = 'POS - Point of Sales';
				if (isset($_GET['sukses'])){
					$kode_transaksi = $this->uri->segment(3);

					$data['judul'] = $kode_transaksi;
					$data['kode'] = $kode_transaksi;
					$data['description'] = description();
					$data['keywords'] = keywords();
					$data['rows'] = $this->db->query("SELECT * FROM rb_penjualan a JOIN rb_konsumen b ON a.id_pembeli=b.id_konsumen JOIN rb_kota c ON b.kota_id=c.kota_id where a.kode_transaksi='$kode_transaksi'")->row_array();
					$data['record'] = $this->db->query("SELECT a.kode_transaksi, b.*, c.nama_produk, c.gambar, c.satuan, c.berat, c.produk_seo, d.nama_reseller FROM `rb_penjualan` a JOIN rb_penjualan_detail b ON a.id_penjualan=b.id_penjualan JOIN rb_produk c ON b.id_produk=c.id_produk JOIN rb_reseller d ON c.id_reseller=d.id_reseller where a.kode_transaksi='".$kode_transaksi."'");
					$data['total'] = $this->db->query("SELECT a.kode_transaksi, a.kurir, a.service, a.proses, sum(a.ongkir) as ongkir, sum(b.harga_jual*b.jumlah) as total, sum(b.diskon*b.jumlah) as diskon_total, sum(c.berat*b.jumlah) as total_berat FROM `rb_penjualan` a JOIN rb_penjualan_detail b ON a.id_penjualan=b.id_penjualan JOIN rb_produk c ON b.id_produk=c.id_produk where a.kode_transaksi='".$kode_transaksi."'")->row_array();
					$data['unik'] = $this->db->query("SELECT * FROM rb_penjualan_otomatis where kode_transaksi='".$kode_transaksi."'")->row_array();

					$this->template->load(template().'/template',template().'/reseller/app/pos_transaksi_sukses',$data);
				}else{
					$this->template->load(template().'/template',template().'/reseller/app/pos_transaksi',$data);
				}

		}
	}

	function alamat_terpilih(){
		cek_session_members();
		if ($this->session->sesi_alamatx=='' OR $this->session->sesi_alamatx=='0'){
			$alamat = $this->db->query("SELECT '(Alamat Utama)' as 'alamat_utama', 0 as 'idl', z.nama_lengkap, z.no_hp, z.alamat_lengkap, z.kordinat_lokasi, a.subdistrict_id as kecamatan_id, a.subdistrict_name as kecamatan, b.city_name as kota, c.province_name as provinsi FROM `rb_konsumen` z LEFT JOIN `tb_ro_subdistricts` a ON z.kecamatan_id=a.subdistrict_id LEFT JOIN tb_ro_cities b ON z.kota_id=b.city_id LEFT JOIN tb_ro_provinces c ON z.provinsi_id=c.province_id where z.id_konsumen='".explode('.',$this->session->idpx)[0]."'")->result();
			echo json_encode($alamat);
		}else{
			$alamat = $this->db->query("SELECT '(Alamat Lainnya)' as 'alamat_utama', z.id_konsumen_alamat as idl, z.nama_lengkap, z.no_hp, z.alamat_lengkap, z.kordinat_lokasi, a.subdistrict_id as kecamatan_id, a.subdistrict_name as kecamatan, b.city_name as kota, c.province_name as provinsi FROM `rb_konsumen_alamat` z JOIN `tb_ro_subdistricts` a ON z.kecamatan_id=a.subdistrict_id JOIN tb_ro_cities b ON z.kota_id=b.city_id JOIN tb_ro_provinces c ON z.provinsi_id=c.province_id where z.id_konsumen_alamat='".$this->session->sesi_alamatx."'")->result();
			echo json_encode($alamat);
		}
	}

	function show_produk(){
		cek_session_members();
		$show_produk = $this->db->query("SELECT a.*, b.*, c.nama_reseller, (a.harga_jual-a.diskon) as harga_jual_diskon FROM rb_penjualan_temp a JOIN rb_produk b ON a.id_produk=b.id_produk JOIN rb_reseller c ON b.id_reseller=c.id_reseller where b.id_reseller='".reseller($this->session->id_konsumen)."' AND a.session='".$this->session->idpx."' ORDER BY id_penjualan_detail ASC")->result();
		echo json_encode($show_produk);
	}

	function show_tagihan(){
		cek_session_members();
		$show_tagihan = $this->db->query("SELECT sum((a.harga_jual-a.diskon)*a.jumlah) as total, sum(a.jumlah*b.berat) as berat FROM `rb_penjualan_temp` a JOIN rb_produk b ON a.id_produk=b.id_produk where session='".$this->session->idpx."' AND checked='Y'")->result();
		echo json_encode($show_tagihan);
	}

	function add_produk(){
		cek_session_members();
		if (cetak($this->input->post('jumlah'))>'0'){
			$id_produk = $this->input->post('produk');
			$qty = $this->input->post('jumlah');
			$id_reseller = reseller($this->session->id_konsumen);
			$id_produk_cari   = $this->input->post('produk');
			$idp_transaksi = $this->session->idpx;
			$queryx = $this->db->query("SELECT * FROM rb_produk where id_reseller='$id_reseller' AND id_produk='$id_produk_cari' AND aktif='Y'");
			
				if ($queryx->num_rows()>=1){
					$harga = $queryx->row_array();
					$cek_keranjang = $this->db->query("SELECT a.session, b.jenis_produk FROM `rb_penjualan_temp` a JOIN rb_produk b ON a.id_produk=b.id_produk where a.session='".$idp_transaksi."' AND b.jenis_produk!='$harga[jenis_produk]'");
					if ($cek_keranjang->num_rows()<=0){
						$variasi_nominal = 0;
						$cek_sell = $this->db->query("SELECT id_reseller FROM rb_produk where id_produk='$id_produk'")->row_array();

						$temp = $this->db->query("SELECT sum(jumlah) as jumlah FROM rb_penjualan_temp where session='$idp_transaksi' AND id_produk='$id_produk'")->row_array();
						$disk = $this->model_app->edit('rb_produk_diskon',array('id_produk'=>$id_produk,'id_reseller'=>$id_reseller))->row_array();

						if ($disk['diskon']==''){ $diskon = 0; }else{ $diskon = $disk['diskon']; }

							$keterangan_order = "Harga Satuan ($harga[satuan])";
							$satuan = $harga['satuan'];
							$harga_konsumen = $harga['harga_konsumen'];
							$jumlah_pcs = $qty;


						$cek = $this->model_app->view_where('rb_penjualan_temp',array('session'=>$idp_transaksi,'id_produk'=>$id_produk, 'keterangan_order'=>$keterangan_order))->num_rows();
						if ($cek >=1){
							if ($jumlah_pcs>(stok($id_reseller,$id_produk_cari)-$temp['jumlah'])){
								echo json_encode('Maaf, Stok Tidak mencukupi.');
							}else{
								$result = $this->db->query("UPDATE rb_penjualan_temp SET jumlah=jumlah+$qty where session='".$idp_transaksi."' AND id_produk='$id_produk' AND keterangan_order='$keterangan_order'");
								echo json_encode($result);
							}
						}else{

							$temp = $this->db->query("SELECT sum(jumlah) as jumlah_pcs FROM rb_penjualan_temp where session='$idp_transaksi' AND id_produk='$id_produk'")->row_array();
							if ($jumlah_pcs>(stok($id_reseller,$id_produk_cari)-$temp['jumlah'])){
								echo json_encode('Maaf, Stok Tidak mencukupi.');
							}else{
								$data = array('session'=>$idp_transaksi,
											'id_produk'=>$id_produk,
											'jumlah'=>$jumlah_pcs,
											'diskon'=>$diskon,
											'harga_jual'=>$harga_konsumen,
											'satuan'=>$satuan,
											'keterangan_order'=>$keterangan_order,
											'waktu_order'=>date('Y-m-d H:i:s'));
								$result = $this->model_app->insert('rb_penjualan_temp',$data);
								echo json_encode($result);
							}
						}
					}else{
						echo json_encode('Produk Digital dan Fisik tidak bisa disatukan dalam 1 keranjang.');
					}
				}else{
					echo json_encode('Produk tidak ditemukan!');
				}
		}else{
			echo json_encode('Anda belum mengisikan Jumlah Produk');
		}
	}

	function delete_produk(){
		$result = $this->db->query("DELETE FROM rb_penjualan_temp where id_penjualan_detail='".cetak($this->input->post('id'))."'");
		echo json_encode($result);
	}

	function qty_produk(){
		$prd = $this->db->query("SELECT b.* FROM rb_penjualan_temp a JOIN rb_produk b ON a.id_produk=b.id_produk where a.id_level='0' AND a.id_penjualan_detail='".cetak($this->input->post('id'))."'")->row_array();
		if (cetak($this->input->post('qty'))<=stok($prd['id_reseller'],$prd['id_produk'])){
			$data = array('jumlah'=>$this->input->post('qty'));
			$where = array('id_penjualan_detail' => $this->input->post('id'));
			$this->model_app->update('rb_penjualan_temp', $data, $where);
			echo json_encode(array('pesan'=>'Berhasil update Data','value'=>'1'));
		}else{
			echo json_encode(array('pesan'=>'Maaf Stok Tidak mencukupi.','value'=>'0'));
		}
	}

	function selesai(){
		if (isset($_POST['selesai'])){
			$iden = $this->model_app->view_where('identitas',array('id_identitas'=>'1'))->row_array();
			$id_konsumen = $this->session->idpx;
			$id_konsumenx = explode('.',$this->session->idpx)[0];
			
			$kon = $this->model_reseller->profile_konsumen($id_konsumenx)->row_array();
			$keterangan = NULL;
			$dropshipper = '';

			$kode_transaksix = 'TRX-'.$id_konsumen;
			if ($this->session->idpx!=''){
				$reseller_cek = $this->db->query("SELECT b.id_reseller FROM `rb_penjualan_temp` a JOIN rb_produk b ON a.id_produk=b.id_produk where session='".$this->session->idpx."' AND a.checked='Y' GROUP BY b.id_reseller");
				$noo = 1;
				$fee_admin = 0;
				$kupon_pusat = 0;
				foreach ($reseller_cek->result_array() as $row) {
					$kode_kurir = '';
					$proses = '4';
					$group_sesi = NULL;
					$fileName = NULL;
					$session_ongkir = '0';
					$pejl = $this->db->query("SELECT id_konsumen FROM rb_reseller where id_reseller='$row[id_reseller]'")->row_array();

					$data = array('kode_transaksi'=>$kode_transaksix,
								'id_pembeli'=>$id_konsumenx,
								'id_penjual'=>$row['id_reseller'],
								'status_pembeli'=>'konsumen',
								'status_penjual'=>'reseller',
								'kode_kurir'=>$kode_kurir,
								'kurir'=>'kasir',
								'service'=>'kasir',
								'ongkir'=>$session_ongkir,
								'keterangan'=>$keterangan,
								'waktu_transaksi'=>date('Y-m-d H:i:s'),
								'proses'=>$proses,
								'fee_admin'=>$fee_admin,
								'dropshipper'=>$dropshipper,
								'group_order'=>$group_sesi); 
					$this->model_app->insert('rb_penjualan',$data);
					$idp = $this->db->insert_id();
					$this->session->set_userdata(array('idp_end'=>$idp));

					$no = 1;
					$keranjang = $this->db->query("SELECT a.*, b.id_reseller, b.fee_produk, b.pre_order, b.harga_konsumen as harga_konsumen_sharia, b.id_produk_perusahaan FROM `rb_penjualan_temp` a JOIN rb_produk b ON a.id_produk=b.id_produk where session='".$this->session->idpx."' AND b.id_reseller='$row[id_reseller]' AND a.checked='Y'");
					foreach ($keranjang->result_array() as $row) {
						if (config('fee_produk')=='0'){ 
							$fee_produk = $row['fee_produk']/100*$row['harga_jual'];
						}elseif (config('fee_produk')>'0'){ 
							$fee_produk = config('fee_produk')/100*$row['harga_jual'];
						}else{ 
							$fee_produk = 0; 
						}
						$keterangan_order = $row['keterangan_order'];

						$dataa = array('id_penjualan'=>$idp,
									'id_produk'=>$row['id_produk'],
									'jumlah'=>$row['jumlah'],
									'diskon'=>$row['diskon'],
									'harga_jual'=>$row['harga_jual'],
									'fee_produk_end'=>$fee_produk,
									'preorder'=>$row['pre_order'],
									'keterangan_order'=>$keterangan_order,
									'satuan'=>$row['satuan']);
						$this->model_app->insert('rb_penjualan_detail',$dataa);
						$idp_detail = $this->db->insert_id();
						$no++;
					}
					$noo++;
				}

				$this->db->query("DELETE FROM rb_penjualan_temp where session='".$this->session->idpx."' AND checked='Y'");
				$this->session->unset_userdata('idpx');
				$this->session->unset_userdata('idp_end');
			}

			$tong = $this->db->query("SELECT sum(ongkir) as ongkir FROM `rb_penjualan` where kode_transaksi='".$kode_transaksix."'")->row_array();
			$ttal = $this->db->query("SELECT sum((b.harga_jual-b.diskon)*b.jumlah) as total FROM `rb_penjualan` a JOIN rb_penjualan_detail b ON a.id_penjualan=b.id_penjualan where a.kode_transaksi='".$kode_transaksix."'")->row_array();
			$total_tagihan = $ttal['total'];
			$angka_acak = 0;
			$total_tagihan_akhir = $total_tagihan;

			// Bayar tanpa saldo
			$data_otomatis = array('kode_transaksi'=>$kode_transaksix,
						'nominal'=>$total_tagihan_akhir,
						'saldo'=>'2',
						'catatan'=>'kasir',
						'waktu_proses'=>date('Y-m-d H:i:s'));
			$this->model_app->insert('rb_penjualan_otomatis',$data_otomatis);
			redirect('app/pos/'.$kode_transaksix.'?sukses');
		}else{
			redirect('app/pos');
		}
	}

}