<?php 
    echo "<div class='col-md-12'>
              <div class='box box-info'>
                <div class='box-header with-border'>
                  <h3 class='box-title'>Buat Donasi ".$_GET['oleh']."</h3>
                </div>
              <div class='box-body'>";
              $attributes = array('class'=>'form-horizontal','role'=>'form');
              echo form_open_multipart($this->uri->segment(1).'/tambah_donasi?oleh='.$_GET['oleh'],$attributes); 
          echo "<div class='col-md-12'>
                  <table class='table table-condensed'>
                  <tbody>
                    <input type='hidden' name='id' value=''>
                    <tr><th width='120px' scope='row'>Judul</th>    <td><input type='text' class='form-control' name='judul' required></td></tr>
                    <tr><th scope='row'>Kategori</th>    <td><select class='form-control' name='id_donasi_kategori' required>
                                                              <option value='' selected>- Pilih -</option>";
                                                              $ds_donasi = $this->db->query("SELECT * FROM ds_donasi_kategori ORDER BY id_donasi_kategori ASC");
                                                              foreach ($ds_donasi->result_array() as $row) {
                                                                echo "<option value='$row[id_donasi_kategori]'>$row[nama_donasi]</option>";
                                                              }
                                                                echo "</select></td></tr>
                    <tr><th scope='row'>Deskripsi</th>    <td><textarea class='form-control' name='deskripsi' style='height:200px' required></textarea></td></tr>
                    <tr><th scope='row'>Target Dana</th>    <td><input type='text' class='form-control formatNumber' name='target_dana' required></td></tr>
                    <tr><th scope='row'>Berakhir</th>    <td><input type='date' class='form-control' name='akhir_periode' required></td></tr>
                    <tr><th scope='row'>Alamat</th>    <td><textarea class='form-control' name='alamat' style='height:100px' required></textarea></td></tr>
                    <tr><th scope='row'>Foto</th>    <td><input type='file' class='form-control' name='lampiran'></td></tr>
                  </tbody>
                  </table>
                </div>
              
              <div class='box-footer'>
                    <button type='submit' name='submit' class='btn btn-info'>Tambahkan</button>
                    <a href='#' onclick=\"window.history.go(-1); return false;\"><button type='button' class='btn btn-default pull-right'>Cancel</button></a>
                    
                  </div>
            </div></div></div>";
            echo form_close();
