<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class GuestController extends CI_Controller {
    function __construct(){
		parent::__construct();

		$this->load->model("GuestModel");
		date_default_timezone_set('America/Guatemala');
	}


	function error(){

		$this->load->view('error404');
	}



	function index(){
        $data['products'] = $this->GuestModel->getProducts();
		$this->load->view('index',$data);
	}


    function quienesSomos(){
        $data['history'] = $this->GuestModel->getHistory();
		$this->load->view('somos',$data);
    }


	function innovacion(){
		$this->load->view('innovacion');
	}


	function cocina(){
		$data['products'] = $this->GuestModel->getProductsCocina();
		$this->load->view('cocina', $data);
	}


	function hogar(){
		$data['products'] = $this->GuestModel->getProductsHogar();
		$this->load->view('hogar',$data);
	}


	function getProductCocina($sku) {
		if ($sku) {
			$data['productInfo'] = $this->GuestModel->productInfo($sku);
			$id_product = $this->GuestModel->getProductIdBySku($sku);
			$id_category = $this->GuestModel->getProductCategoryBySku($sku);
			$data['getproductGalleryById'] = $this->GuestModel->getproductGalleryById($id_product);
			$data['getSliderGalleryById'] = $this->GuestModel->getSliderGalleryById($id_product);

			if ($data['productInfo'] && $id_category == '1') {
				$this->load->view('producto', $data);
			} else {
				$data['productInfo'] = NULL; 
				$this->load->view('error404', $data); 
			}
		} 
	}

	function getProductHogar($sku) {
		if ($sku) {
			$data['productInfo'] = $this->GuestModel->productInfo($sku);
			$id_product = $this->GuestModel->getProductIdBySku($sku);
			$id_category = $this->GuestModel->getProductCategoryBySku($sku);
			$data['getproductGalleryById'] = $this->GuestModel->getproductGalleryById($id_product);
			$data['getSliderGalleryById'] = $this->GuestModel->getSliderGalleryById($id_product);

			if ($data['productInfo'] && $id_category == '2') {
				$this->load->view('producto', $data);
			} else {
				$data['productInfo'] = NULL; 
				$this->load->view('error404', $data); 
			}
		} 
	}


	public function blog(){
		$allBlogs = $this->GuestModel->getBlogPosts();
	
		$blogPrincipal = null;
		$blogsSecundarios = [];
	
		// Buscar el blog principal (posición 1)
		foreach ($allBlogs as $blog) {
			if ($blog->blog_position == 1) {
				$blogPrincipal = $blog;
				break;
			}
		}
	
		// Si no hay un blog con posición 1, usar el primer blog con posición 0
		if (!$blogPrincipal) {
			foreach ($allBlogs as $blog) {
				if ($blog->blog_position == 0) {
					$blogPrincipal = $blog;
					break;
				}
			}
		}
	
		// Filtrar blogs secundarios excluyendo el principal y mostrar solo los primeros 5
		$count = 0;
		foreach ($allBlogs as $blog) {
			if ($blog->blog_position == 0 && $blog !== $blogPrincipal) {
				if ($count < 4) {
					$blogsSecundarios[] = $blog;
				}
				$count++;
			}
		}
	
		$data['blogPrincipal'] = $blogPrincipal;
		$data['blogsSecundarios'] = $blogsSecundarios;
	
		$this->load->view('blog', $data);
	}

	public function cargarMasBlogs(){
		if ($this->input->is_ajax_request()) {
			$offset = $this->input->post('offset'); // Offset enviado por AJAX
			$limit = 4; // Número de blogs que se cargarán
	
			$blogs = $this->GuestModel->getBlogsPaginados($limit, $offset);
	
			echo json_encode($blogs);
		} else {
			show_404();
		}
	}

	function article(){
		$short_url = $this->input->get('name');
		$data['blogByShortUrl'] = $this->GuestModel->blogByShortUrl($short_url);
		$blogCategory = $this->GuestModel->blogCategory($short_url);
		$data['getRelatedArticles'] = $this->GuestModel->getRelatedArticles($blogCategory,$short_url);

		if($data['blogByShortUrl']){
			$this->load->view('article',$data);
		}else{
			$this->load->view('error404', $data); 
		}
	}


	function soporte(){
		$this->load->view('soporte');
	}


	function garantia(){
		$this->load->view('garantia');
	}


	function manuales(){
		$this->load->view('manuales');
	}

	function contacto(){
		$this->load->view('contacto');
	}


	function contactForm(){
		$data = $this->input->post();

	    $this->sendMail(
	        $data['name'],
	        $data['company'],
	        $data['email'],
	        $data['phone'],
	        $data['type'],
	        $data['message']
	    );
	    $this->sendMailCustomer(
	        $data['name'],
	        $data['company'],
	        $data['email'],
	        $data['phone'],
	        $data['type'],
	        $data['message']
	    );
    	echo json_encode($this->GuestModel->contactForm($data));

	}

	function sendMail($name, $company, $email, $phone, $type, $message) {
	    $this->load->library('email');

	    // Asigna los datos a un arreglo para enviarlos a la vista
	    $data = [
	        'name' => $name,
	        'company' => $company,
	        'phone' => $phone,
	        'email' => $email,
	        'type' => $type,
	        'message' => $message
	    ];

	    $subject = 'Nuevo mensaje de sitio web';
	    $fromName = 'Morphy Richards';
	    $fromEmail = 'contacto@morphyrichards.com.gt';
	    // $to = 'contacto@morphyrichards.com.gt';
	    $to = 'fernando.vasquez@makitha.com';

	    // Cargar la vista del correo con los datos
	    $messageContent = $this->load->view('email', $data, TRUE);

	    // Configurar el correo
	    $this->email->from($fromEmail, $fromName);
	    $this->email->to($to);
	    $this->email->subject($subject);
	    $this->email->message($messageContent);

	    // Enviar el correo y devolver el resultado
	    return $this->email->send();
	}

	function sendMailCustomer($name, $company, $email, $phone, $type, $message) {
	    $this->load->library('email');

	    // Asigna los datos a un arreglo para enviarlos a la vista
	    $data = [
	        'name' => $name,
	        'company' => $company,
	        'phone' => $phone,
	        'email' => $email,
	        'type' => $type,
	        'message' => $message
	    ];

	    $subject = 'Nuevo mensaje de sitio web';
	    $fromName = 'Morphy Richards';
	    $fromEmail = 'contacto@morphyrichards.com.gt';
	    $to = $email;
	    // $to = 'vasquez.fernando94@gmail.com';

	    // Cargar la vista del correo con los datos
	    $messageContent = $this->load->view('emailCustomer', $data, TRUE);

	    // Configurar el correo
	    $this->email->from($fromEmail, $fromName);
	    $this->email->to($to);
	    $this->email->subject($subject);
	    $this->email->message($messageContent);

	    // Enviar el correo y devolver el resultado
	    return $this->email->send();
	}


	function lanzamientos(){
		$this->load->view('lanzamientos');
	}


	function warrantyForm(){
		$data = $this->input->post();

	    $this->sendMailWarranty(
	        $data['name'],
	        $data['email'],
	        $data['phone'],
	        $data['product'],
	        $data['message']
	    );
	    $this->sendMailWarrantyCustomer(
	        $data['name'],
	        $data['email'],
	        $data['phone'],
	        $data['product'],
	        $data['message']
	    );
    	echo json_encode($this->GuestModel->warrantyForm($data));

	}

	function sendMailWarranty($name, $email, $phone, $product, $message) {
	    $this->load->library('email');

	    // Asigna los datos a un arreglo para enviarlos a la vista
	    $data = [
	        'name' => $name,
	        'email' => $email,
	        'phone' => $phone,
	        'product' => $product,
	        'message' => $message
	    ];

	    $subject = 'Nuevo mensaje de sitio web';
	    $fromName = 'Morphy Richards';
	    $fromEmail = 'soporte@morphyrichards.com.gt';
	    // $to = 'soporte@morphyrichards.com.gt';
	    $to = 'fernando.vasquez@makitha.com';

	    // Cargar la vista del correo con los datos
	    $messageContent = $this->load->view('emailWarranty', $data, TRUE);

	    // Configurar el correo
	    $this->email->from($fromEmail, $fromName);
	    $this->email->to($to);
	    $this->email->subject($subject);
	    $this->email->message($messageContent);

	    // Enviar el correo y devolver el resultado
	    return $this->email->send();
	}

	function sendMailWarrantyCustomer($name, $email, $phone, $product, $message) {
	    $this->load->library('email');

	    // Asigna los datos a un arreglo para enviarlos a la vista
	    $data = [
	        'name' => $name,
	        'email' => $email,
	        'phone' => $phone,
	        'product' => $product,
	        'message' => $message
	    ];

	    $subject = 'Nuevo mensaje de sitio web';
	    $fromName = 'Morphy Richards';
	    $fromEmail = 'soporte@morphyrichards.com.gt';
	    $to = $email;
	    // $to = 'vasquez.fernando94@gmail.com';

	    // Cargar la vista del correo con los datos
	    $messageContent = $this->load->view('emailCustomerWarranty', $data, TRUE);

	    // Configurar el correo
	    $this->email->from($fromEmail, $fromName);
	    $this->email->to($to);
	    $this->email->subject($subject);
	    $this->email->message($messageContent);

	    // Enviar el correo y devolver el resultado
	    return $this->email->send();
	}
}
