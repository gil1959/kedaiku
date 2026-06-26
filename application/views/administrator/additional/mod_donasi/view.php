            <div class="col-xs-12">  
              <div class="box">
                <div class="box-header">
                  <h3 class="box-title">Penggalangan Dana oleh <?= $_GET['oleh']; ?></h3>
                  <a class='pull-right btn btn-primary btn-sm' href='<?php echo base_url().$this->uri->segment(1); ?>/tambah_donasi?oleh=<?=$_GET['oleh'];?>'>Tambahkan Data</a>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <table id="example1" class="table table-bordered table-striped table-condensed">
                    <thead>
                      <tr>
                        <th style='width:20px'>No</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Donasi belum Proses</th>
                        <th>Donasi Terkumpul</th>
                        <th>Akhir Periode</th>
                        <th>Status</th>
                        <th style='width:70px'>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                  <?php 
                    $no = 1;
                    foreach ($record->result_array() as $row){
                    $donasi_pending = $this->db->query("SELECT sum(nominal_donasi) as total FROM ds_donasi_masuk where id_donasi='$row[id_donasi]' AND  status_donasi='Pending'")->row_array();
                    $donasi_terkumpul = $this->db->query("SELECT sum(nominal_donasi) as total FROM ds_donasi_masuk where id_donasi='$row[id_donasi]' AND status_donasi='Dibayar'")->row_array();
                    if ($donasi_terkumpul['total']>=$row['target_dana']){
                      $status = "<span class='label bg-green'>Selesai</span>";
                    }else{
                      $status = "<span class='label bg-yellow'>Diproses</span>";
                    }
                    echo "<tr><td>$no</td>
                              <td>$row[judul]</td>
                              <td>$row[nama_donasi]</td>
                              <td>".rupiah($donasi_pending['total'])."</td>
                              <td>".rupiah($donasi_terkumpul['total'])."</td>
                              <td>".tgl_indo($row['akhir_periode'])."</td>
                              <td>$status</td>
                              <td><center>
                                <a class='btn btn-primary btn-xs' title='Detail Data' href='".base_url().$this->uri->segment(1)."/edit_donasi/$row[id_donasi]?oleh=$_GET[oleh]'><span class='glyphicon glyphicon-search'></span> Detail</a>
                              </center></td>
                          </tr>";
                      $no++;
                    }
                  ?>
                  </tbody>
                </table>
              </div>