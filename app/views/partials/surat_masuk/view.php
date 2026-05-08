
<?php
$comp_model = new SharedController;

$csrf_token = Csrf :: $token;

//Page Data Information from Controller
$data = $this->view_data;

//$rec_id = $data['__tableprimarykey'];
$page_id = Router::$page_id; //Page id from url

$view_title = $this->view_title;

$show_header = $this->show_header;
$show_edit_btn = $this->show_edit_btn;
$show_delete_btn = $this->show_delete_btn;
$show_export_btn = $this->show_export_btn;

?>

<section class="page">
    
    <?php
    if( $show_header == true ){
    ?>
    
    <div  class="bg-light p-3 mb-3">
        <div class="container">
            
            <div class="row ">
                
                <div class="col-12 comp-grid">
                    <h3 class="record-title">View  Surat Masuk</h3>
                    
                </div>
                
            </div>
        </div>
    </div>
    
    <?php
    }
    ?>
    
    <div  class="">
        <div class="container">
            
            <div class="row ">
                
                <div class="col-md-12 comp-grid">
                    
                    <?php $this :: display_page_errors(); ?>
                    
                    <div  class=" animated fadeIn">
                        <?php
                        
                        $counter = 0;
                        if(!empty($data)){
                        
                        
                        
                        $counter++;
                        ?>
                        <div class="page-records ">
                            <table class="table table-hover table-borderless table-striped">
                                <!-- Table Body Start -->
                                <tbody>
                                    
                                    <tr>
                                        <th class="title"> Id Surat :</th>
                                        <td class="value"> <?php echo $data['id_surat']; ?> </td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <th class="title"> Nomor Surat :</th>
                                        <td class="value"> <?php echo $data['nomor_surat']; ?> </td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <th class="title"> Tanggal Surat :</th>
                                        <td class="value"> <?php echo $data['tanggal_surat']; ?> </td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <th class="title"> Tanggal Terima :</th>
                                        <td class="value"> <?php echo $data['tanggal_terima']; ?> </td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <th class="title"> File Surat :</th>
                                        <td class="value"><?php Html :: page_link_file($data['file_surat']); ?></td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <th class="title"> Diterima Oleh :</th>
                                        <td class="value"> <?php echo $data['diterima_oleh']; ?> </td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <th class="title"> Disposisi1 :</th>
                                        <td class="value"> <?php echo $data['disposisi1']; ?> </td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <th class="title"> Disposisi2 :</th>
                                        <td class="value"> <?php echo $data['disposisi2']; ?> </td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <th class="title"> Kategori :</th>
                                        <td class="value"> <?php echo $data['kategori']; ?> </td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <th class="title"> Lampiran Disposisi :</th>
                                        <td class="value"><?php Html :: page_link_file($data['lampiran_disposisi']); ?></td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <th class="title"> Kategori Lainnya :</th>
                                        <td class="value"> <?php echo $data['kategori_lainnya']; ?> </td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <th class="title"> Perihal Surat :</th>
                                        <td class="value"> <?php echo $data['perihal_surat']; ?> </td>
                                    </tr>
                                    
                                    
                                </tbody>
                                <!-- Table Body End -->
                                <tfoot>
                                    <tr>
                                        
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="p-3">
                            
                            
                            <a class="btn btn-sm btn-info"  href="<?php print_link("surat_masuk/edit/$data[id_surat]"); ?>">
                                <i class="fa fa-edit"></i> 
                            </a>
                            
                            
                            <a class="btn btn-sm btn-danger recordDeletePromptAction"  href="<?php print_link("surat_masuk/delete/$data[id_surat]/?csrf_token=$csrf_token"); ?>" >
                                <i class="fa fa-times"></i> 
                            </a>
                            
                            
                            <button class="btn btn-sm btn-primary export-btn">
                                <i class="fa fa-save"></i> 
                            </button>
                            
                            
                        </div>
                        <?php
                        }
                        else{
                        ?>
                        <!-- Empty Record Message -->
                        <div class="text-muted p-3">
                            <i class="fa fa-ban"></i> No Record Found
                        </div>
                        <?php
                        }
                        ?>
                    </div>
                    
                </div>
                
            </div>
        </div>
    </div>
    
</section>
