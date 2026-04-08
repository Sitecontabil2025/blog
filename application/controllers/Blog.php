<<<<<<< HEAD
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog extends CI_Controller {
    public $dados = array();
    public $limit = 6;

    public function __construct(){
        parent::__construct();

        $this->dados['escritorio'] = 'ESCRITORIO CONTABIL';
        $this->dados['titulo'] = 'Blog';
        $this->dados['descricao'] = 'Atuamos no mercado auxiliando as empresas, quanto a sua constituição, administração, consultorias e quando necessário, no encerramento das mesmas. Possuímos uma equipe de profissionais gabaritados nas áreas contábil, fiscal, trabalhista e de assessoria.';
        $this->dados['cor'] = '#E52828';
        $this->dados['theme'] = 'light';
        $this->dados['endereco'] = 'ENDEREÇO';
        $this->dados['numero'] = 'NUMERO';
        $this->dados['complemento'] = '';
        $this->dados['bairro'] = 'BAIRRO';
        $this->dados['cidade'] = 'CIDADE';
        $this->dados['estado'] = 'ESTADO';
        $this->dados['cep'] = 'CEP';
        $this->dados['telefone'] = '(11)1234-1234';
        $this->dados['whatsapp'] = '(11)1234-1234';
        $this->dados['email'] = 'contato@dominio.com.br';
        $this->dados['mapa'] = 'Localização';
        $this->dados['facebook'] = 'facebook.com';
        $this->dados['instagram'] = 'instagram.com';
        $this->dados['linkedin'] = 'linkedin.com';
        $this->dados['twitter'] = 'x.com';
        $this->dados['site'] = 'https://dominio.com.br/';
    }

	public function index(){
        $this->dados['periodicos'] = get_json('https://sitecontabil.com.br/periodicos/json');
		$this->load->view('blog/home', $this->dados);
	}

	public function mais(){
        $dados = $this->input->post();
        $dados['periodicos_mais'] = get_json('https://sitecontabil.com.br/periodicos/json/'.$dados['pagina']);
		$this->load->view('blog/mais', $dados);
	}
	
    public function single($slug=null){
        $this->dados['conteudo'] = get_json('https://sitecontabil.com.br/periodicos/json/single/'.$slug);

        if (empty($this->dados['conteudo'])):
            $this->erro404();
        else:
            $this->dados['titulo'] = $this->dados['conteudo'][0]->title;
            $this->load->view('blog/post', $this->dados);
        endif;
	}

    public function erro404(){
        $this->dados['conteudo'] = array();
        $this->dados['conteudo'][0] = (Object) array();
        $this->dados['conteudo'][0]->title = $this->dados['options']->title;
        $this->dados['conteudo'][0]->description = $this->dados['options']->description;
        $this->dados['conteudo'][0]->seo_title = $this->dados['options']->title;
        $this->dados['conteudo'][0]->seo_description = $this->dados['options']->description;
        $this->dados['conteudo'][0]->seo_keywords = $this->dados['options']->metatags;

		$this->load->view('blog/404', $this->dados);
    }
}
=======
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog extends CI_Controller {
    public $dados = array();
    public $urlBase = 'https://sitecontabil.com.br/periodicos/json';
    public $limit = 6;

    public function __construct(){
        parent::__construct();

        require_once FCPATH . '../dados.php';

        $this->dados['escritorio'] = $escritorio;
        $this->dados['titulo'] = 'Blog';
        $this->dados['descricao'] = $descricao;
        $this->dados['cor'] = $cor;
        $this->dados['theme'] = 'light';
        $this->dados['endereco'] = $endereco;
        $this->dados['bairro'] = $bairro;
        $this->dados['cidade'] = $cidade;
        $this->dados['cep'] = $cep;
        $this->dados['telefone'] = $telefone;
        $this->dados['whatsapp'] = $whatsapp;
        $this->dados['email'] = $email;
        $this->dados['mapa'] = $mapa_link;
        $this->dados['facebook'] = $facebook;
        $this->dados['instagram'] = $instagram;
        $this->dados['linkedin'] = $linkedin;
        $this->dados['twitter'] = $twitter;
        $this->dados['site'] = $site;
    }

	public function index(){
        $this->dados['periodicos'] = get_materias($this->urlBase);
		$this->load->view('blog/home', $this->dados);
	}

	public function mais(){
        $dados = $this->input->post();
        $dados['periodicos_mais'] = get_materias($this->urlBase.'/'.$dados['pagina']);
		$this->load->view('blog/mais', $dados);
	}
	
    public function single($slug=null){
        $this->dados['conteudo'] = get_materias($this->urlBase.'/single/'.$slug);

        if (empty($this->dados['conteudo'])):
            $this->erro404();
        else:
            $this->dados['titulo'] = $this->dados['conteudo'][0]->title;
            $this->load->view('blog/post', $this->dados);
        endif;
	}

    public function erro404(){
        $this->dados['conteudo'] = array();
        $this->dados['conteudo'][0] = (Object) array();
        $this->dados['conteudo'][0]->title = $this->dados['options']->title;
        $this->dados['conteudo'][0]->description = $this->dados['options']->description;
        $this->dados['conteudo'][0]->seo_title = $this->dados['options']->title;
        $this->dados['conteudo'][0]->seo_description = $this->dados['options']->description;
        $this->dados['conteudo'][0]->seo_keywords = $this->dados['options']->metatags;

		$this->load->view('blog/404', $this->dados);
    }
}
>>>>>>> master
