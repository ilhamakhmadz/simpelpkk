<div class="card card-stretch mb-5 mb-xxl-8">
    <!--begin::Header-->
    <div class="card-header border-0 pt-5">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bolder text-dark fs-3"></span>
        </h3>
        <div class="card-toolbar">
            <ul class="nav nav-pills nav-pills-sm nav-light">
                <?php
                $lvl = $this->session->userdata('level_id');
                $tabs = array();
                if ($lvl <= 3) $tabs[] = array('id' => 'kt_tab_pane_1_1', 'label' => 'Kecamatan');
                if ($lvl <= 4) $tabs[] = array('id' => 'kt_tab_pane_1_2', 'label' => 'Desa');
                if ($lvl <= 5) $tabs[] = array('id' => 'kt_tab_pane_1_3', 'label' => 'Dusun');
                if ($lvl <= 6) $tabs[] = array('id' => 'kt_tab_pane_1_4', 'label' => 'RW');
                $tabs[] = array('id' => 'kt_tab_pane_1_5', 'label' => 'RT');
                foreach ($tabs as $i => $tab): ?>
                <li class="nav-item">
                    <button class="nav-link btn btn-active-light btn-color-muted py-2 px-4 fw-bolder me-2 <?= $i==0?'active':'' ?>"
                        data-bs-toggle="tab" href="#<?= $tab['id'] ?>"><?= $tab['label'] ?></button>
                </li>
                <?php endforeach; ?>
            </ul>
            <!-- Tombol Unduh/Cetak -->
            <div class="ms-4">
                <a href="<?= site_url('pokja/pokja1/cetak_excel') ?>" class="btn btn-sm btn-light-success fw-bolder me-2" target="_blank">
                    <i class="fa fa-file-excel"></i> Unduh Excel
                </a>
                <a href="<?= site_url('pokja/pokja1/cetak_pdf') ?>" class="btn btn-sm btn-light-danger fw-bolder" target="_blank">
                    <i class="fa fa-print"></i> Cetak
                </a>
            </div>
        </div>
    </div>
    <!--end::Header-->
    <!--begin::Body-->
    <div class="card-body pt-2 pb-0 mt-n3">
        <div class="tab-content mt-5" id="myTabTables1">
            <?php
            $tab_configs = array();
            if ($lvl <= 3) $tab_configs[] = array('id'=>'kt_tab_pane_1_1', 'table'=>'dataTable_kecamatan');
            if ($lvl <= 4) $tab_configs[] = array('id'=>'kt_tab_pane_1_2', 'table'=>'dataTable_desa');
            if ($lvl <= 5) $tab_configs[] = array('id'=>'kt_tab_pane_1_3', 'table'=>'dataTable_dusun');
            if ($lvl <= 6) $tab_configs[] = array('id'=>'kt_tab_pane_1_4', 'table'=>'dataTable_rw');
            $tab_configs[] = array('id'=>'kt_tab_pane_1_5', 'table'=>'dataTable_rt');

            foreach ($tab_configs as $idx => $cfg):
                $active = ($idx == 0) ? 'active show' : '';
            ?>
            <div class="tab-pane fade <?= $active ?>" id="<?= $cfg['id'] ?>" role="tabpanel">
                <div class="table-responsive">
                    <table id="<?= $cfg['table'] ?>" class="table table-striped table-row-bordered gy-5 gs-7">
                        <thead>
                            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                                <th></th>
                                <th>No</th>
                                <th>Tahun</th>
                                <th>Nama Wilayah</th>
                                <th>Jml. Kader</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php $this->load->view('delete-modal'); ?>
