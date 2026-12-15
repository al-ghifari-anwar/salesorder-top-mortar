<?php
defined('BASEPATH') or exit('No direct script access allowed');

class MDetailSuratJalan extends CI_Model
{

    public $id_surat_jalan;
    public $id_produk;
    public $price;
    public $qty_produk;
    public $amount;
    public $is_bonus;
    public $no_voucher;

    public function getAll($id_surat_jalan)
    {
        $this->db->join('tb_produk', 'tb_produk.id_produk = tb_detail_surat_jalan.id_produk');
        $this->db->join('tb_satuan', 'tb_satuan.id_satuan = tb_produk.id_satuan');
        $query = $this->db->get_where('tb_detail_surat_jalan', ['id_surat_jalan' => $id_surat_jalan])->result_array();
        return $query;
    }

    public function getById($id)
    {
        $query = $this->db->get_where('tb_detail_surat_jalan', ['id_detail_surat_jalan' => $id])->row_array();
        return $query;
    }

    public function getByIdProdukAndSj($id_produk, $id_surat_jalan)
    {
        $this->db->select('SUM(qty_produk) AS qty_produk, nama_produk');
        $this->db->join('tb_produk', 'tb_produk.id_produk = tb_detail_surat_jalan.id_produk');
        $this->db->join('tb_satuan', 'tb_satuan.id_satuan = tb_produk.id_satuan');
        $query = $this->db->get_where('tb_detail_surat_jalan', ['tb_detail_surat_jalan.id_produk' => $id_produk, 'id_surat_jalan' => $id_surat_jalan])->row_array();
        return $query;
    }

    public function getSoldItems($id_city = null)
    {
        $this->db->select("nama_produk, SUM(qty_produk) AS qty_produk, tb_produk.id_produk, name_satuan");
        $this->db->join('tb_produk', 'tb_produk.id_produk = tb_detail_surat_jalan.id_produk');
        $this->db->join('tb_surat_jalan', 'tb_surat_jalan.id_surat_jalan = tb_detail_surat_jalan.id_surat_jalan');
        $this->db->join('tb_contact', 'tb_contact.id_contact = tb_surat_jalan.id_contact');
        $this->db->join('tb_city', 'tb_city.id_city = tb_produk.id_city');
        $this->db->join('tb_satuan', 'tb_satuan.id_satuan = tb_produk.id_satuan');
        if ($id_city != null) {
            $this->db->where('tb_city.id_city', $id_city);
        }
        if ($this->session->userdata('level_user') == 'admin_c') {
            $this->db->where('tb_city.id_city', $this->session->userdata('id_city'));
        }
        $this->db->group_by('tb_produk.id_satuan');
        $query = $this->db->get_where('tb_detail_surat_jalan', ['tb_surat_jalan.is_closing' => 1, 'id_distributor' => $this->session->userdata('id_distributor')])->result_array();

        return $query;
    }

    public function getSoldItemsGlobal($id_city = null)
    {
        $this->db->select("nama_produk, SUM(qty_produk) AS qty_produk, tb_produk.id_produk, name_satuan");
        $this->db->join('tb_produk', 'tb_produk.id_produk = tb_detail_surat_jalan.id_produk');
        $this->db->join('tb_surat_jalan', 'tb_surat_jalan.id_surat_jalan = tb_detail_surat_jalan.id_surat_jalan');
        $this->db->join('tb_city', 'tb_city.id_city = tb_produk.id_city');
        $this->db->join('tb_satuan', 'tb_satuan.id_satuan = tb_produk.id_satuan');
        if ($id_city != null) {
            $this->db->where('tb_city.id_city', $id_city);
        }
        if ($this->session->userdata('level_user') == 'admin_c') {
            $this->db->where('tb_city.id_city', $this->session->userdata('id_city'));
        }
        $this->db->group_by('tb_produk.nama_produk');
        $query = $this->db->get_where('tb_detail_surat_jalan', ['tb_surat_jalan.is_closing' => 1, 'id_distributor' => $this->session->userdata('id_distributor')])->result_array();

        return $query;
    }

    public function getSoldItemsByDateGlobal($id_city = null, $dateFrom = null, $dateTo = null)
    {
        $this->db->select("nama_produk, SUM(qty_produk) AS qty_produk, tb_produk.id_produk, name_satuan");
        $this->db->join('tb_produk', 'tb_produk.id_produk = tb_detail_surat_jalan.id_produk');
        $this->db->join('tb_surat_jalan', 'tb_surat_jalan.id_surat_jalan = tb_detail_surat_jalan.id_surat_jalan');
        $this->db->join('tb_city', 'tb_city.id_city = tb_produk.id_city');
        $this->db->join('tb_satuan', 'tb_satuan.id_satuan = tb_produk.id_satuan');
        if ($this->session->userdata('level_user') == 'admin_c') {
            $this->db->where('tb_city.id_city', $this->session->userdata('id_city'));
        }
        if ($id_city != null) {
            $this->db->where('tb_city.id_city', $id_city);
        }
        $this->db->group_by('tb_produk.nama_produk');
        $query = $this->db->get_where('tb_detail_surat_jalan', ['tb_surat_jalan.is_closing' => 1, 'tb_surat_jalan.date_closing >= ' => $dateFrom, 'tb_surat_jalan.date_closing <= ' => $dateTo, 'id_distributor' => $this->session->userdata('id_distributor')])->result_array();

        return $query;
    }

    public function getNotClosingItemsByDateGlobal($date = null, $id_city = null)
    {
        $this->db->select("nama_produk, SUM(qty_produk) AS qty_produk, tb_produk.id_produk, name_satuan");
        $this->db->join('tb_produk', 'tb_produk.id_produk = tb_detail_surat_jalan.id_produk');
        $this->db->join('tb_surat_jalan', 'tb_surat_jalan.id_surat_jalan = tb_detail_surat_jalan.id_surat_jalan');
        $this->db->join('tb_city', 'tb_city.id_city = tb_produk.id_city');
        $this->db->join('tb_satuan', 'tb_satuan.id_satuan = tb_produk.id_satuan');
        if ($this->session->userdata('level_user') == 'admin_c') {
            $this->db->where('tb_city.id_city', $this->session->userdata('id_city'));
        }
        if ($id_city != null) {
            $this->db->where('tb_city.id_city', $id_city);
        } else {
            $this->db->where('tb_city.group_city', 1);
        }
        $this->db->group_by('tb_produk.nama_produk');
        $query = $this->db->get_where('tb_detail_surat_jalan', ['tb_surat_jalan.is_closing' => 0, 'DATE(tb_surat_jalan.dalivery_date) >= ' => $date])->result_array();

        return $query;
    }

    public function getNotClosingItemsByDatePerItem($date = null, $id_city = null, $nama_produk = null)
    {
        $this->db->select("nama_produk, SUM(qty_produk) AS qty_produk, tb_produk.id_produk, name_satuan");
        $this->db->join('tb_produk', 'tb_produk.id_produk = tb_detail_surat_jalan.id_produk');
        $this->db->join('tb_surat_jalan', 'tb_surat_jalan.id_surat_jalan = tb_detail_surat_jalan.id_surat_jalan');
        $this->db->join('tb_city', 'tb_city.id_city = tb_produk.id_city');
        $this->db->join('tb_satuan', 'tb_satuan.id_satuan = tb_produk.id_satuan');
        if ($this->session->userdata('level_user') == 'admin_c') {
            $this->db->where('tb_city.id_city', $this->session->userdata('id_city'));
        }
        if ($id_city != null) {
            $this->db->where('tb_city.id_city', $id_city);
        } else {
            $this->db->where('tb_city.group_city', 1);
        }
        if ($nama_produk != null) {
            $this->db->where('nama_produk', $nama_produk);
        }
        $this->db->group_by('tb_produk.nama_produk');
        $query = $this->db->get_where('tb_detail_surat_jalan', ['tb_surat_jalan.is_closing' => 0, 'DATE(tb_surat_jalan.dalivery_date) >= ' => $date])->row_array();

        return $query;
    }

    public function getSoldItemsGlobalForTotal($id_city = null)
    {
        $this->db->select("nama_produk, SUM(qty_produk) AS qty_produk, tb_produk.id_produk, name_satuan");
        $this->db->join('tb_produk', 'tb_produk.id_produk = tb_detail_surat_jalan.id_produk');
        $this->db->join('tb_surat_jalan', 'tb_surat_jalan.id_surat_jalan = tb_detail_surat_jalan.id_surat_jalan');
        $this->db->join('tb_contact', 'tb_contact.id_contact = tb_surat_jalan.id_contact');
        $this->db->join('tb_city', 'tb_city.id_city = tb_produk.id_city');
        $this->db->join('tb_satuan', 'tb_satuan.id_satuan = tb_produk.id_satuan');
        if ($id_city != null) {
            $this->db->where('tb_city.id_city', $id_city);
        }
        if ($this->session->userdata('level_user') == 'admin_c') {
            $this->db->where('tb_city.id_city', $this->session->userdata('id_city'));
        }
        $this->db->group_by('tb_produk.id_satuan');
        $query = $this->db->get_where('tb_detail_surat_jalan', ['tb_surat_jalan.is_closing' => 1, 'id_distributor' => $this->session->userdata('id_distributor')])->result_array();

        return $query;
    }

    public function getSoldItemsByDate($id_city = null, $dateFrom = null, $dateTo = null)
    {
        $this->db->select("tb_produk.id_produk, nama_produk, SUM(qty_produk) AS qty_produk, tb_produk.id_produk, name_satuan, tb_produk.harga_produk");
        $this->db->join('tb_produk', 'tb_produk.id_produk = tb_detail_surat_jalan.id_produk');
        $this->db->join('tb_surat_jalan', 'tb_surat_jalan.id_surat_jalan = tb_detail_surat_jalan.id_surat_jalan');
        $this->db->join('tb_contact', 'tb_contact.id_contact = tb_surat_jalan.id_contact');
        $this->db->join('tb_city', 'tb_city.id_city = tb_produk.id_city');
        $this->db->join('tb_satuan', 'tb_satuan.id_satuan = tb_produk.id_satuan');
        if ($this->session->userdata('level_user') == 'admin_c') {
            $this->db->where('tb_city.id_city', $this->session->userdata('id_city'));
        }
        if ($id_city != null) {
            $this->db->where('tb_city.id_city', $id_city);
        }
        $this->db->group_by('tb_produk.nama_produk');

        if ($this->session->userdata('id_distributor') == 1) {
            $query = $this->db->get_where('tb_detail_surat_jalan', ['tb_surat_jalan.is_closing' => 1, 'tb_surat_jalan.date_closing >= ' => $dateFrom, 'tb_surat_jalan.date_closing <= ' => $dateTo, 'group_city' => $this->session->userdata('id_distributor')])->result_array();
        } else {
            $query = $this->db->get_where('tb_detail_surat_jalan', ['tb_surat_jalan.is_closing' => 1, 'tb_surat_jalan.date_closing >= ' => $dateFrom, 'tb_surat_jalan.date_closing <= ' => $dateTo, 'id_distributor' => $this->session->userdata('id_distributor')])->result_array();
        }

        return $query;
    }

    public function getSoldItemsSjByDate($id_city = null, $dateFrom = null, $dateTo = null, $id_produk = null)
    {
        $this->db->select("tb_surat_jalan.id_surat_jalan, tb_produk.id_produk, nama_produk, SUM(qty_produk) AS qty_produk, tb_produk.id_produk, name_satuan, tb_produk.harga_produk");
        $this->db->join('tb_produk', 'tb_produk.id_produk = tb_detail_surat_jalan.id_produk');
        $this->db->join('tb_surat_jalan', 'tb_surat_jalan.id_surat_jalan = tb_detail_surat_jalan.id_surat_jalan');
        $this->db->join('tb_contact', 'tb_contact.id_contact = tb_surat_jalan.id_contact');
        $this->db->join('tb_city', 'tb_city.id_city = tb_produk.id_city');
        $this->db->join('tb_satuan', 'tb_satuan.id_satuan = tb_produk.id_satuan');
        if ($this->session->userdata('level_user') == 'admin_c') {
            $this->db->where('tb_city.id_city', $this->session->userdata('id_city'));
        }
        if ($id_city != null) {
            $this->db->where('tb_city.id_city', $id_city);
        }
        $this->db->where('tb_produk.id_produk', $id_produk);
        $this->db->group_by('tb_surat_jalan.id_surat_jalan');
        $this->db->order_by('tb_surat_jalan.dalivery_date', 'DESC');
        $query = $this->db->get_where('tb_detail_surat_jalan', ['tb_surat_jalan.is_closing' => 1, 'tb_surat_jalan.date_closing >= ' => $dateFrom, 'tb_surat_jalan.date_closing <= ' => $dateTo, 'id_distributor' => $this->session->userdata('id_distributor')])->result_array();

        return $query;
    }

    public function getSoldItemsByDateGlobalForTotal($id_city = null, $dateFrom = null, $dateTo = null)
    {
        $this->db->select("nama_produk, SUM(qty_produk) AS qty_produk, tb_produk.id_produk, name_satuan");
        $this->db->join('tb_produk', 'tb_produk.id_produk = tb_detail_surat_jalan.id_produk');
        $this->db->join('tb_surat_jalan', 'tb_surat_jalan.id_surat_jalan = tb_detail_surat_jalan.id_surat_jalan');
        $this->db->join('tb_contact', 'tb_contact.id_contact = tb_surat_jalan.id_contact');
        $this->db->join('tb_city', 'tb_city.id_city = tb_produk.id_city');
        $this->db->join('tb_satuan', 'tb_satuan.id_satuan = tb_produk.id_satuan');
        if ($this->session->userdata('level_user') == 'admin_c') {
            $this->db->where('tb_city.id_city', $this->session->userdata('id_city'));
        }
        if ($id_city != null) {
            $this->db->where('tb_city.id_city', $id_city);
        }
        $this->db->group_by('tb_produk.id_satuan');

        if ($this->session->userdata('id_distributor') == 1) {
            $query = $this->db->get_where('tb_detail_surat_jalan', ['tb_surat_jalan.is_closing' => 1, 'tb_surat_jalan.date_closing >= ' => $dateFrom, 'tb_surat_jalan.date_closing <= ' => $dateTo, 'group_city' => $this->session->userdata('id_distributor')])->result_array();
        } else {
            $query = $this->db->get_where('tb_detail_surat_jalan', ['tb_surat_jalan.is_closing' => 1, 'tb_surat_jalan.date_closing >= ' => $dateFrom, 'tb_surat_jalan.date_closing <= ' => $dateTo, 'id_distributor' => $this->session->userdata('id_distributor')])->result_array();
        }

        return $query;
    }

    public function getClosingItemByIdContact($id_contact, $lastMonth)
    {
        $this->db->select("nama_produk, SUM(qty_produk) AS qty_produk, tb_produk.id_produk");
        $this->db->join('tb_produk', 'tb_produk.id_produk = tb_detail_surat_jalan.id_produk');
        $this->db->join('tb_surat_jalan', 'tb_surat_jalan.id_surat_jalan = tb_detail_surat_jalan.id_surat_jalan');
        $this->db->join('tb_city', 'tb_city.id_city = tb_produk.id_city');
        $query = $this->db->get_where('tb_detail_surat_jalan', ['tb_surat_jalan.is_closing' => 1, 'tb_surat_jalan.id_contact' => $id_contact, 'MONTH(tb_surat_jalan.date_closing) =' => $lastMonth])->row_array();

        return $query;
    }

    public function setBonusItem($id_surat_jalan, $id_promo, $id_city)
    {
        $city = $this->db->get_where('tb_city', ['id_city' => $id_city])->row_array();
        $id_gudang_stok = $city['id_gudang_stok'];
        $gudang = $this->db->get_where('tb_gudang_stok', ['id_gudang_stok' => $id_gudang_stok])->row_array();

        if ($id_promo != 0) {
            $promo = $this->db->get_where('tb_promo', ['id_promo' => $id_promo])->row_array();
            $kelipatan_promo_toko = $promo['kelipatan_promo'];

            $promoList = $this->db->where('kelipatan_promo <=', $kelipatan_promo_toko)->order_by('kelipatan_promo', 'DESC')->get('tb_promo')->result_array();

            $this->db->select("tb_produk.id_produk, SUM(qty_produk) AS qty_produk, harga_produk ");
            $this->db->join('tb_produk', 'tb_produk.id_produk = tb_detail_surat_jalan.id_produk');
            $this->db->group_by("id_produk");
            $items = $this->db->get_where('tb_detail_surat_jalan', ['id_surat_jalan' => $id_surat_jalan, 'is_bonus' => 0])->result_array();

            $total_qty_products = count($items);
            $total_sisa_qty_no_bonus = 0;
            $total_qty_bonus = 0;

            //Debug
            $debugData = [];

            foreach ($items as $item) {
                $id_produk = $item['id_produk'];
                $produk = $this->db->get_where('tb_produk', ['id_produk' => $id_produk])->row_array();
                $id_master_produk = $produk['id_master_produk'];
                $masterProduk = $this->db->get_where('tb_master_produk', ['id_master_produk' => $id_master_produk])->row_array();

                if ($masterProduk['is_default_promo'] == 1) {
                    $bonusQty = $this->setBonusProgressive($item['qty_produk'], $promoList);

                    $multiplier = $item['qty_produk'] / $promo['kelipatan_promo'];

                    if ($bonusQty['bonus'] > 0) {
                        $total_qty_bonus += $bonusQty['bonus'];
                        $total_sisa_qty_no_bonus += $bonusQty['sisa'];

                        $this->id_surat_jalan = $id_surat_jalan;
                        $this->id_produk = $item['id_produk'];
                        $this->qty_produk = $bonusQty['bonus'];
                        $this->price = $item['harga_produk'];
                        $this->amount = 0;
                        $this->is_bonus = 1;

                        $this->db->insert('tb_detail_surat_jalan', $this);
                    } else {
                        $total_sisa_qty_no_bonus += $bonusQty['sisa'];

                        $debugData[] = [
                            'type' => 'ADD_SISA',
                            'val' => $bonusQty['sisa'],
                        ];
                    }
                } else {
                    $multiplier = $item['qty_produk'] / $masterProduk['kelipatan_promo'];

                    if (floor($multiplier) > 0) {
                        if ($this->session->userdata('id_distributor') != 6) {
                            // if ($currentStok >= $promo['bonus_promo']) {
                            $this->id_surat_jalan = $id_surat_jalan;
                            $this->id_produk = $item['id_produk'];
                            $this->qty_produk = floor($multiplier) * $masterProduk['bonus_promo'];
                            $this->price = $item['harga_produk'];
                            $this->amount = 0;
                            $this->is_bonus = 1;

                            $this->db->insert('tb_detail_surat_jalan', $this);
                            // }
                        } else {
                            $this->id_surat_jalan = $id_surat_jalan;
                            $this->id_produk = $item['id_produk'];
                            $this->qty_produk = floor($multiplier) * $masterProduk['bonus_promo'];
                            $this->price = $item['harga_produk'];
                            $this->amount = 0;
                            $this->is_bonus = 1;

                            $this->db->insert('tb_detail_surat_jalan', $this);
                        }
                    }
                }
            }

            // Add bonus if there is sisa
            if ($total_sisa_qty_no_bonus > 0) {
                $promo = $this->db->get_where('tb_promo', ['id_promo' => $id_promo])->row_array();

                $promoList = $this->db->where('kelipatan_promo <=', $promo['kelipatan_promo'])->order_by('kelipatan_promo', 'DESC')->get('tb_promo')->result_array();

                $bonusQty = $this->setBonusProgressive($total_sisa_qty_no_bonus, $promoList);

                if ($bonusQty['bonus'] > 0) {
                    $total_qty_bonus += $bonusQty['bonus'];
                    $total_sisa_qty_no_bonus = $bonusQty['sisa'];

                    $cheapestProduct = $this->getCheapestProduct($id_surat_jalan);

                    $sjDetailData = [
                        'id_surat_jalan' => $id_surat_jalan,
                        'id_produk' => $cheapestProduct['id_produk'],
                        'price' => $cheapestProduct['harga_produk'],
                        'qty_produk' => $bonusQty['bonus'],
                        'amount' => 0,
                        'is_bonus' => 1,
                        'type_bonus' => 'SISA>0',
                        'created_at' => date('Y-m-d H:i:s'),
                    ];

                    $this->db->insert('tb_detail_surat_jalan', $sjDetailData);
                } else {

                    $total_qty_bonus += 1;

                    $cheapestProduct = $this->getCheapestProduct($id_surat_jalan);

                    if ($cheapestProduct['harga_produk'] > 1000) {
                        $sjDetailData = [
                            'id_surat_jalan' => $id_surat_jalan,
                            'id_produk' => $cheapestProduct['id_produk'],
                            'price' => $cheapestProduct['harga_produk'],
                            'qty_produk' => 1,
                            'amount' => 0,
                            'is_bonus' => 1,
                            'type_bonus' => 'SISA_1',
                            'created_at' => date('Y-m-d H:i:s'),
                        ];

                        $this->db->insert('tb_detail_surat_jalan', $sjDetailData);
                    }
                }
            }

            // Set Bonus If Per Produk Not Match Minimum, Use qty Whole Order
            if ($total_qty_bonus == 0) {
                // if ($contact['id_promo'] != 0) {
                $promo = $this->db->get_where('tb_promo', ['id_promo' => $id_promo])->row_array();

                $promoList = $this->db->where('kelipatan_promo <=', $promo['kelipatan_promo'])->order_by('kelipatan_promo', 'DESC')->get('tb_promo')->result_array();

                // $kelipatan_promo = $promo['kelipatan_promo'];

                // $multiplier = $total_qty_products / $kelipatan_promo;

                $bonusQty = $this->setBonusProgressive($total_qty_products, $promoList);

                if ($bonusQty['bonus'] > 0) {
                    $cheapestProduct = $this->getCheapestProduct($id_surat_jalan);

                    $sjDetailData = [
                        'id_surat_jalan' => $id_surat_jalan,
                        'id_produk' => $cheapestProduct['id_produk'],
                        'price' => $cheapestProduct['harga_produk'],
                        'qty_produk' => $bonusQty['bonus'],
                        'amount' => 0,
                        'is_bonus' => 1,
                        'type_bonus' => 'WHOLE',
                        'created_at' => date('Y-m-d H:i:s'),
                    ];

                    $this->db->insert('tb_detail_surat_jalan', $sjDetailData);
                    // $this->id_surat_jalan = $id_surat_jalan;
                    // $this->id_produk = $cheapestProduct['id_produk'];
                    // $this->qty_produk = $bonusQty['bonus'];
                    // $this->price = $cheapestProduct['harga_produk'];
                    // $this->amount = 0;
                    // $this->is_bonus = 1;

                    // $this->db->insert('tb_detail_surat_jalan', $this);
                } else {
                    $total_sisa_qty_no_bonus += $bonusQty['sisa'];
                }
                // }
            }

            return [
                'bonus' => $total_qty_bonus,
                'sisa' => $total_sisa_qty_no_bonus,
            ];
        }
    }

    public function setBonusProgressive($qty, $promoList)
    {
        $sisaQty   = $qty;
        $totalBonus = 0;

        foreach ($promoList as $promo) {
            if ($sisaQty < $promo['kelipatan_promo']) {
                continue;
            }

            $kelipatan = floor($sisaQty / $promo['kelipatan_promo']);

            if ($kelipatan > 0) {
                $totalBonus += $kelipatan * $promo['bonus_promo'];
                $sisaQty    -= $kelipatan * $promo['kelipatan_promo'];
            }
        }

        return [
            'bonus' => $totalBonus,
            'sisa' => $sisaQty,
        ];
    }

    public function insert()
    {
        $post = $this->input->post();
        $id_produk = $post['id_produk'];
        $id_city = $post['id_city'];

        $city = $this->db->get_where('tb_city', ['id_city' => $id_city])->row_array();
        $id_gudang_stok = $city['id_gudang_stok'];
        $gudang = $this->db->get_where('tb_gudang_stok', ['id_gudang_stok' => $id_gudang_stok])->row_array();

        $this->id_surat_jalan = $post['id_surat_jalan'];
        $this->id_produk = $post['id_produk'];
        $this->qty_produk = $post['qty_produk'];

        $produk = $this->db->get_where('tb_produk', ['id_produk' => $id_produk])->row_array();
        $this->price = $post['harga_produk'];
        $retur = $post['is_retur'];
        $is_voucher = $post['is_voucher'];

        $dateCutoff = "2025-07-20 00:00:00";

        $id_master_produk = $produk['id_master_produk'];
        $masterProduk = $this->db->get_where('tb_master_produk', ['id_master_produk' => $id_master_produk])->row_array();

        $this->db->select('SUM(jml_stok) AS jml_stokIn');
        $getStokIn = $this->db->get_where('tb_stok', ['id_gudang_stok' => $id_gudang_stok, 'id_master_produk' => $id_master_produk, 'status_stok' => 'in', 'tb_stok.created_at >' => $dateCutoff])->row_array();

        $stokIn = $getStokIn['jml_stokIn'];

        $this->db->select('SUM(qty_produk) AS jml_stokOut');
        $this->db->join('tb_produk', 'tb_produk.id_produk = tb_detail_surat_jalan.id_produk');
        $this->db->join('tb_surat_jalan', 'tb_surat_jalan.id_surat_jalan = tb_detail_surat_jalan.id_surat_jalan');
        $this->db->join('tb_master_produk', 'tb_master_produk.id_master_produk = tb_produk.id_master_produk');
        $this->db->where("tb_produk.id_city IN (SELECT id_city FROM tb_city WHERE id_gudang_stok = $id_gudang_stok)", NULL, FALSE);
        $getStokOut = $this->db->get_where('tb_detail_surat_jalan', ['tb_master_produk.id_master_produk' => $id_master_produk, 'tb_surat_jalan.dalivery_date >' => $dateCutoff])->row_array();


        $stokOut = $getStokOut['jml_stokOut'];

        $currentStok = $stokIn - $stokOut;

        // echo 'out' . $stokOut;
        // echo $this->db->last_query();
        // die;
        $queryOut =  $this->db->last_query();

        // if ($this->session->userdata('id_distributor') != 6) {

        //     if ($post['qty_produk'] > $currentStok) {
        //         $this->session->set_flashdata('failed', "Stok <b>" . $masterProduk['name_master_produk'] . "</b> tidak mencukupi, sisa stok bebas: <b>" . $currentStok . "</b>");
        //         redirect('surat-jalan/' . $post['id_surat_jalan']);
        //     }

        //     if ($currentStok <= 0) {
        //         $this->session->set_flashdata('failed', "Stok <b>" . $masterProduk['name_master_produk'] . "</b> sudah habis");
        //         redirect('surat-jalan/' . $post['id_surat_jalan']);
        //     }
        // }

        if ($this->price == 0) {
            $this->session->set_flashdata('failed', "Terjadi kesalahan, harap input ulang produk");
            redirect('surat-jalan/' . $post['id_surat_jalan']);
        }

        if ($produk['harga_produk'] ==  0) {
            $this->session->set_flashdata('failed', "Terjadi kesalahan, harap input ulang produk");
            redirect('surat-jalan/' . $post['id_surat_jalan']);
        }

        if ($retur == false) {
            $this->amount = $post['harga_produk'] * $post['qty_produk'];
            $this->is_bonus = 0;
        } else {
            $this->amount = 0;
            $this->is_bonus = 2;
        }

        $no_voucher = "";
        $id_surat_jalan = $this->id_surat_jalan;
        if ($is_voucher == true) {
            $jmlVoucher = $post['jml_voucher'];
            if ($this->qty_produk > $jmlVoucher) {
                $this->session->set_flashdata('failed', "Jumlah item tidak sesuai dengan jumlah voucher!");
                redirect('surat-jalan/' . $this->id_surat_jalan);
            } else {
                $this->amount = 0;
                $this->is_bonus = 1;
                if ($post['harga_produk'] > 70000) {
                    $this->amount = ($post['harga_produk'] - 70000) * $post['qty_produk'];
                    $this->is_bonus = 0;
                }
                $this->no_voucher = $post['no_vouchers'];
                $id_surat_jalan = $this->id_surat_jalan;
                $no_voucher = $this->no_voucher;

                $cekProdukVc = $this->db->query("SELECT * FROM tb_detail_surat_jalan WHERE id_surat_jalan = '$id_surat_jalan' AND no_voucher IN ('" . $no_voucher . "')")->result_array();

                // echo json_encode($cekProdukVc);
                // die;
                if ($cekProdukVc != null) {
                    $this->db->where_in('no_voucher', explode(',', $no_voucher));
                    $this->db->update('tb_voucher', ['is_used' => 1, 'used_date' => date('Y-m-d H:i:s')]);

                    $this->session->set_flashdata('failed', "Produk dengan voucher telah ditambahkan, tidak bisa menambahkan lagi!");
                    redirect('surat-jalan/' . $this->id_surat_jalan);
                }
            }
        }

        $query = $this->db->insert('tb_detail_surat_jalan', $this);

        if ($query) {
            if (!empty($no_voucher)) {
                $cekProdukVc = $this->db->where('id_surat_jalan', $id_surat_jalan)->where_in('no_voucher', explode(',', $no_voucher))->get('tb_detail_surat_jalan');

                // echo json_encode($cekProdukVc);
                // die;
                if ($cekProdukVc != null) {
                    $this->db->where_in('no_voucher', explode(',', $no_voucher));
                    $this->db->update('tb_voucher', ['is_used' => 1, 'used_date' => date('Y-m-d H:i:s')]);

                    $this->session->set_flashdata('failed', "Produk dengan voucher telah ditambahkan, tidak bisa menambahkan lagi!");
                    redirect('surat-jalan/' . $this->id_surat_jalan);
                }
            }

            $this->session->set_flashdata('success', "Berhasil Sisa Stok Bebas:" . $currentStok - $post['qty_produk']);
            redirect('surat-jalan/' . $this->id_surat_jalan);
        } else {
            $this->session->set_flashdata('failed', "Gagal menyimpan data surat jalan!");
            redirect('surat-jalan');
        }
    }

    public function insertretur()
    {
        $post = $this->input->post();
        $id_produk = $post['id_produk'];
        $id_city = $post['id_city'];

        $city = $this->db->get_where('tb_city', ['id_city' => $id_city])->row_array();
        $id_gudang_stok = $city['id_gudang_stok'];
        $gudang = $this->db->get_where('tb_gudang_stok', ['id_gudang_stok' => $id_gudang_stok])->row_array();

        $this->id_surat_jalan = $post['id_surat_jalan'];
        $this->id_produk = $post['id_produk'];
        $this->qty_produk = $post['qty_produk'];

        $produk = $this->db->get_where('tb_produk', ['id_produk' => $id_produk])->row_array();
        $this->price = $post['harga_produk'];
        $retur = 1;
        $is_voucher = $post['is_voucher'];

        $dateCutoff = "2025-07-20 00:00:00";

        $id_master_produk = $produk['id_master_produk'];
        $masterProduk = $this->db->get_where('tb_master_produk', ['id_master_produk' => $id_master_produk])->row_array();

        $this->db->select('SUM(jml_stok) AS jml_stokIn');
        $getStokIn = $this->db->get_where('tb_stok', ['id_gudang_stok' => $id_gudang_stok, 'id_master_produk' => $id_master_produk, 'status_stok' => 'in', 'tb_stok.created_at >' => $dateCutoff])->row_array();

        $stokIn = $getStokIn['jml_stokIn'];

        $this->db->select('SUM(qty_produk) AS jml_stokOut');
        $this->db->join('tb_produk', 'tb_produk.id_produk = tb_detail_surat_jalan.id_produk');
        $this->db->join('tb_surat_jalan', 'tb_surat_jalan.id_surat_jalan = tb_detail_surat_jalan.id_surat_jalan');
        $this->db->join('tb_master_produk', 'tb_master_produk.id_master_produk = tb_produk.id_master_produk');
        $this->db->where("tb_produk.id_city IN (SELECT id_city FROM tb_city WHERE id_gudang_stok = $id_gudang_stok)", NULL, FALSE);
        $getStokOut = $this->db->get_where('tb_detail_surat_jalan', ['tb_master_produk.id_master_produk' => $id_master_produk, 'tb_surat_jalan.dalivery_date >' => $dateCutoff])->row_array();


        $stokOut = $getStokOut['jml_stokOut'];

        $currentStok = $stokIn - $stokOut;

        // echo 'out' . $stokOut;
        // echo $this->db->last_query();
        // die;
        $queryOut =  $this->db->last_query();

        // if ($this->session->userdata('id_distributor') != 6) {

        //     if ($post['qty_produk'] > $currentStok) {
        //         $this->session->set_flashdata('failed', "Stok <b>" . $masterProduk['name_master_produk'] . "</b> tidak mencukupi, sisa stok bebas: <b>" . $currentStok . "</b>");
        //         redirect('surat-jalan/' . $post['id_surat_jalan']);
        //     }

        //     if ($currentStok <= 0) {
        //         $this->session->set_flashdata('failed', "Stok <b>" . $masterProduk['name_master_produk'] . "</b> sudah habis");
        //         redirect('surat-jalan/' . $post['id_surat_jalan']);
        //     }
        // }

        if ($this->price == 0) {
            $this->session->set_flashdata('failed', "Terjadi kesalahan, harap input ulang produk");
            redirect('surat-jalan/' . $post['id_surat_jalan']);
        }

        if ($produk['harga_produk'] ==  0) {
            $this->session->set_flashdata('failed', "Terjadi kesalahan, harap input ulang produk");
            redirect('surat-jalan/' . $post['id_surat_jalan']);
        }

        if ($retur == false) {
            $this->amount = $post['harga_produk'] * $post['qty_produk'];
            $this->is_bonus = 0;
        } else {
            $this->amount = 0;
            $this->is_bonus = 2;
        }

        $no_voucher = "";
        $id_surat_jalan = $this->id_surat_jalan;

        $jmlVoucher = $post['jml_voucher'];

        $priceRetur = $post['price_retur'];

        if ($this->qty_produk > $jmlVoucher) {
            $this->session->set_flashdata('failed', "Jumlah item tidak sesuai dengan jumlah voucher!");
            redirect('surat-jalan/' . $this->id_surat_jalan);
        } else {
            $this->amount = 0;
            $this->is_bonus = 1;
            if ($post['harga_produk'] > 70000) {
                $this->amount = ($post['harga_produk'] - 70000) * $post['qty_produk'];
                $this->is_bonus = 0;
            }
            $this->no_voucher = $post['no_vouchers'];
            $id_surat_jalan = $this->id_surat_jalan;
            $no_voucher = $this->no_voucher;

            // Add Value price Retur
            $this->amount = $this->amount + $priceRetur;

            $cekProdukVc = $this->db->query("SELECT * FROM tb_detail_surat_jalan WHERE id_surat_jalan = '$id_surat_jalan' AND no_voucher IN ('" . $no_voucher . "')")->result_array();

            // echo json_encode($cekProdukVc);
            // die;
            if ($cekProdukVc != null) {
                $this->db->where_in('no_voucher', explode(',', $no_voucher));
                $this->db->update('tb_voucher', ['is_used' => 1, 'used_date' => date('Y-m-d H:i:s')]);

                $this->session->set_flashdata('failed', "Produk dengan voucher telah ditambahkan, tidak bisa menambahkan lagi!");
                redirect('surat-jalan/' . $this->id_surat_jalan);
            }
        }

        $query = $this->db->insert('tb_detail_surat_jalan', $this);

        if ($query) {
            if (!empty($no_voucher)) {
                $cekProdukVc = $this->db->where('id_surat_jalan', $id_surat_jalan)->where_in('no_voucher', explode(',', $no_voucher))->get('tb_detail_surat_jalan');

                // echo json_encode($cekProdukVc);
                // die;
                if ($cekProdukVc != null) {
                    $this->db->where_in('no_voucher', explode(',', $no_voucher));
                    $this->db->update('tb_voucher', ['is_used' => 1, 'used_date' => date('Y-m-d H:i:s')]);

                    $this->session->set_flashdata('failed', "Produk dengan voucher telah ditambahkan, tidak bisa menambahkan lagi!");
                    redirect('surat-jalan/' . $this->id_surat_jalan);
                }
            }

            $this->session->set_flashdata('success', "Berhasil Sisa Stok Bebas:" . $currentStok - $post['qty_produk']);
            redirect('surat-jalan/' . $this->id_surat_jalan);
        } else {
            $this->session->set_flashdata('failed', "Gagal menyimpan data surat jalan!");
            redirect('surat-jalan');
        }
    }

    public function update($id)
    {
        $post = $this->input->post();
        $id_produk = $post['id_produk'];
        $id_city = $post['id_city'];

        $city = $this->db->get_where('tb_city', ['id_city' => $id_city])->row_array();
        $id_gudang_stok = $city['id_gudang_stok'];
        $gudang = $this->db->get_where('tb_gudang_stok', ['id_gudang_stok' => $id_gudang_stok])->row_array();

        $this->id_surat_jalan = $post['id_surat_jalan'];
        $this->id_produk = $post['id_produk'];
        $this->qty_produk = $post['qty_produk'];

        $produk = $this->db->get_where('tb_produk', ['id_produk' => $id_produk])->row_array();

        $id_master_produk = $produk['id_master_produk'];
        $masterProduk = $this->db->get_where('tb_master_produk', ['id_master_produk' => $id_master_produk])->row_array();

        $this->db->select('SUM(jml_stok) AS jml_stokIn');
        $getStokIn = $this->db->get_where('tb_stok', ['id_gudang_stok' => $id_gudang_stok, 'id_master_produk' => $id_master_produk, 'status_stok' => 'in'])->row_array();

        $stokIn = $getStokIn['jml_stokIn'];

        $dateCutoff = date("Y-m-d H:i:s", strtotime("2025-07-20 00:00:00"));
        $this->db->select('SUM(qty_produk) AS jml_stokOut');
        $getStokOut = $this->db->get_where('tb_detail_surat_jalan', ['id_produk' => $id_produk, 'created_at >' => $dateCutoff])->row_array();

        $stokOut = $getStokOut['jml_stokOut'];

        $currentStok = $stokIn - $stokOut;

        // if ($this->session->userdata('id_distributor') != 6) {
        //     if ($post['qty_produk'] > $currentStok) {
        //         $this->session->set_flashdata('failed', "Stok <b>" . $masterProduk['name_master_produk'] . "</b> tidak mencukupi, sisa stok: <b>" . $currentStok . "</b>");
        //         redirect('surat-jalan/' . $post['id_surat_jalan']);
        //     }

        //     if ($currentStok <= 0) {
        //         $this->session->set_flashdata('failed', "Stok <b>" . $masterProduk['name_master_produk'] . "</b> sudah habis");
        //         redirect('surat-jalan/' . $post['id_surat_jalan']);
        //     }
        // }

        if ($post['is_bonus'] == true) {
            $this->is_bonus = 1;
        } else {
            $this->is_bonus = 0;
        }

        $query = $this->db->update('tb_detail_surat_jalan', $this, ['id_detail_surat_jalan' => $id]);

        if ($query) {
            return true;
        } else {
            return false;
        }
    }

    public function create($detailSuratJalanData)
    {
        $query = $this->db->insert('tb_detail_surat_jalan', $detailSuratJalanData);

        if ($query) {
            return true;
        } else {
            return false;
        }
    }

    public function delete($id)
    {
        $detailSj = $this->db->get_where('tb_detail_surat_jalan', ['id_detail_surat_jalan' => $id])->row_array();

        $query = $this->db->delete('tb_detail_surat_jalan', ['id_detail_surat_jalan' => $id]);

        if ($query) {
            if (!empty($detailSj['no_voucher'])) {
                $no_voucher = explode(',', $detailSj['no_voucher']);

                $this->db->where_in('no_voucher', $no_voucher);
                $this->db->update('tb_voucher', ['is_used' => 0, 'used_date' => null]);
            }
            return true;
        } else {
            return false;
        }
    }

    public function getCheapestProduct($id_surat_jalan)
    {
        $this->db->join('tb_produk', 'tb_produk.id_produk = tb_detail_surat_jalan.id_produk');
        $this->db->join('tb_master_produk', 'tb_produk.id_master_produk = tb_master_produk.id_master_produk');
        $this->db->join('tb_satuan', 'tb_satuan.id_satuan = tb_produk.id_satuan');
        $this->db->order_by('tb_produk.harga_produk', 'ASC');
        $query = $this->db->get_where('tb_detail_surat_jalan', ['id_surat_jalan' => $id_surat_jalan])->row_array();

        return $query;
    }
}
