            <div class="col-xs-12">  
              <div class="box">
                <div class="box-header">
                  <h3 class="box-title">Penarikan Dana via Xendit</h3>
                  <a class='pull-right btn btn-primary btn-sm' href='<?php echo base_url(); ?>administrator/tambah_xendit'>Tambahkan Data</a>
                </div><!-- /.box-header -->
                <div class="box-body">
                    <?php 
          echo $this->session->flashdata('message'); 
          $this->session->unset_userdata('message');
        ?>
                  <table id="example1" class="table table-bordered table-striped table-condensed">
                    <thead>
                      <tr>
                        <th style='width:20px'>No</th>
                        <th>External ID</th>
                        <th>Nominal</th>
                        <th>Kode bank</th>
                        <th>Atas Nama</th>
                        <th>No Rekening</th>
                        <th>Status</th>
                        <th>Waktu</th>
                        <th style='width:120px'>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                  <?php 
                    $no = 1;
                    foreach ($record->result_array() as $row){
                    if ($row['id_konsumen']!='0'){
                        $nama = konsumen_data('nama_lengkap',$row['id_konsumen']);
                        $status = "<a title='$nama' href='".base_url()."administrator/detail_konsumen/$row[id_konsumen]'>WDX-KONSUMEN-</a>";
                    }else{
                        $nama = 'Administrator';
                        $status = '';
                    }
                    
                    if ($row['status_xendit']=='COMPLETED'){ $color = 'green'; }else{ $color = 'black'; }
                    echo "<tr><td>$no</td>
                              <td>$status$row[external_id]</td>
                              <td>".rupiah($row['amount'])."</td>
                              <td>$row[bank_code]</td>
                              <td>$row[account_holder_name]</td>
                              <td>$row[account_number]</td>
                              <td style='color:$color'>".($row['status_xendit']==''?'-':$row['status_xendit'])."</td>
                              <td>".jam_tgl_indo($row['waktu_withdraw_xendit'])."</td>
                              <td><center>
                                <a class='btn btn-success btn-xs' title='Lihat Data' href='".base_url()."administrator/xendit?cek=$row[external_id]'><span class='glyphicon glyphicon-search'></span> Cek Status</a>
                              </center></td>
                          </tr>";
                      $no++;
                    }
                  ?>
                  </tbody>
                </table>
              </div>