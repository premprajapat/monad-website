<?php
namespace Drupal\monad;
use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
class Site extends ControllerBase {
  public function build($screen,$slug=NULL){
    if($screen==='admin_content_monad-quotes'){
      $rows=[];
      foreach(\Drupal::database()->select('monad_quotes','q')->fields('q')->orderBy('id','DESC')->extend('Drupal\Core\Database\Query\PagerSelectExtender')->limit(40)->execute() as $r){
        $rows[]=array_map(fn($v)=>['data'=>['#plain_text'=>$v]],[date('Y-m-d H:i',$r->created),$r->name,$r->email,$r->topic,$r->details]);
      }
      return ['#title'=>'Quote enquiries','table'=>['#type'=>'table','#header'=>['Received','Name','Email','Topic','Details'],'#rows'=>$rows,'#empty'=>'No enquiries yet.'],'pager'=>['#type'=>'pager'],'#cache'=>['max-age'=>0]];
    }
    $storage=$this->entityTypeManager()->getStorage('node');
    $ids=$storage->getQuery()->accessCheck(TRUE)->condition('status',1)->condition('type','monad_','STARTS_WITH')->sort('nid')->execute();
    $data=[];$entry=[];$filter='';
    foreach($storage->loadMultiple($ids) as $n){
      $kind=substr($n->bundle(),6);
      $a=['title'=>$n->label(),'nid'=>$n->id(),'kind'=>$kind];
      foreach(['slug','summary','detail','specs','applications','category'] as $k)$a[$k]=$n->hasField('field_me_'.$k)?($n->get('field_me_'.$k)->value??''):'';
      $a['image']='';
      if($n->hasField('field_me_image') && ($file=$n->get('field_me_image')->entity))$a['image']=\Drupal::service('file_url_generator')->generateString($file->getFileUri());
      $data[$kind][$a['slug']]=$a;
    }
    if($slug!==NULL){
      $kind=explode('_',$screen)[0];
      $kind=['products'=>'product','services'=>'service'][$kind]??$kind;
      $entry=$data[$kind][$slug]??throw new NotFoundHttpException();
    }
    if(str_starts_with($screen,'products_dc')){$filter=explode('_',$screen)[2]??'dc';$screen='products';}
    $query=trim(\Drupal::request()->query->get('q',''));
    $assets=base_path().\Drupal::service('extension.list.module')->getPath('monad').'/assets/';
    $out=['#theme'=>'monad_site','#title'=>$entry['title']??($screen==='monad'?'Power electronics and PCB design':ucfirst($screen)),'#view'=>$screen,'#entry'=>$entry,'#data'=>$data,'#root'=>base_path(),'#assets'=>$assets,'#filter'=>$filter,'#query'=>$query,'#manager'=>$this->currentUser()->hasPermission('administer site configuration'),'#attached'=>['library'=>['monad/site']],'#cache'=>['max-age'=>0]];
    if($screen==='monad'||in_array($entry['category']??'',['buck','boost']))$out['#attached']['library'][]='monad/model';
    if($screen==='contact')$out['#form']=$this->formBuilder()->getForm(Form\Quote::class,$data);
    return $out;
  }
}
