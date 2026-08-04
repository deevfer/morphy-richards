<?php

defined('BASEPATH') OR exit('No direct script access allowed');
		
class GuestModel extends CI_Model {
    function __construct() {
        parent::__construct();
    }

    function getProducts() {
        $this->db->select('*');
        $this->db->from('products');

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }

    function getHistory(){
        $this->db->select('*');
        $this->db->from('history');

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }

    function getProductsCocina(){
        $this->db->select('*');
        $this->db->from('products');
        $this->db->where('id_category', '1');

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }


    function getProductsHogar(){
        $this->db->select('*');
        $this->db->from('products');
        $this->db->where('id_category', '2');

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }


    function productInfo($sku){
        $this->db->select('*');
        $this->db->from('products');
        $this->db->where('product_sku', $sku);

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return false;
        }
    }


    function getProductIdBySku($sku) {
        $this->db->select('id_producto');
        $this->db->from('products');
        $this->db->where('product_sku', $sku);
    
        $query = $this->db->get();
    
        if ($query->num_rows() > 0) {
            return (int) $query->row()->id_producto;
        } else {
            return false;
        }
    }


    function getproductGalleryById($id_product){
        $this->db->select('*');
        $this->db->from('products_gallery');
        $this->db->where('id_product_key', $id_product);

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }


    function getSliderGalleryById($id_product){
        $this->db->select('*');
        $this->db->from('products_slider_gallery');
        $this->db->where('id_product_key', $id_product);

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }


    function getProductCategoryBySku($sku){
        $this->db->select('id_category');
        $this->db->from('products');
        $this->db->where('product_sku', $sku);
    
        $query = $this->db->get();
    
        if ($query->num_rows() > 0) {
            return (int) $query->row()->id_category;
        } else {
            return false;
        }
    }


    function getBlogPosts(){
        $this->db->select('*');
        $this->db->from('blog');
        $this->db->join('blog_category', 'blog.blog_category = blog_category.id_blog_category', 'left');

        $query = $this->db->get();
    
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }

    public function getBlogsPaginados($limit, $offset){
        $this->db->select('*');
        $this->db->from('blog');
        $this->db->join('blog_category', 'blog.blog_category = blog_category.id_blog_category', 'left');
        $this->db->where('blog.blog_position', 0);
        $this->db->order_by('blog.blog_date', 'DESC');
        $this->db->limit($limit, $offset);
    
        $query = $this->db->get();
    
        return ($query->num_rows() > 0) ? $query->result() : [];
    }


    function blogByShortUrl($short_url){
        $this->db->select('*');
        $this->db->from('blog');
        $this->db->where('short_url', $short_url);
        $this->db->join('blog_category', 'blog.blog_category = blog_category.id_blog_category', 'left');

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return false;
        }
    }

    function blogCategory($short_url){
        $this->db->select('blog_category');
        $this->db->from('blog');
        $this->db->where('short_url', $short_url);
    
        $query = $this->db->get();
    
        if ($query->num_rows() > 0) {
            return (int) $query->row()->blog_category;
        } else {
            return false;
        }
    }

    function getRelatedArticles($blogCategory, $short_url) {
        $this->db->select('*');
        $this->db->from('blog');
        $this->db->join('blog_category', 'blog.blog_category = blog_category.id_blog_category', 'left');
        $this->db->where('blog.blog_category', $blogCategory); 
        $this->db->where('blog.short_url !=',$short_url);
        $this->db->limit(2); 
        $query = $this->db->get();
    
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }

    function contactForm($data){
        $this->db->insert('contact_form',$data);
        return true;
    }

    function warrantyForm($data){
        $this->db->insert('warranty_form',$data);
        return true;
    }
}
?>