<?php
namespace Drupal\monad\Form;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
class Quote extends FormBase{
 public function getFormId(){return 'monad_quote';}
 public function buildForm(array $form,FormStateInterface $state,$data=[]){
   $options=['general'=>'General enquiry'];
   foreach(['product','service'] as $group)foreach($data[$group]??[] as $key=>$item)$options[$key]=$item['title'];
   $topic=\Drupal::request()->query->get('topic','general');
   $form['name']=['#type'=>'textfield','#title'=>'Name','#required'=>TRUE,'#maxlength'=>100];
   $form['email']=['#type'=>'email','#title'=>'Email','#required'=>TRUE,'#maxlength'=>254];
   $form['topic']=['#type'=>'select','#title'=>'Interested in','#options'=>$options,'#default_value'=>isset($options[$topic])?$topic:'general'];
   $form['details']=['#type'=>'textarea','#title'=>'Project details','#required'=>TRUE,'#maxlength'=>3000];
   $form['submit']=['#type'=>'submit','#value'=>'Send enquiry'];
   return $form;
 }
 public function validateForm(array &$form,FormStateInterface $state){
   if(!\Drupal::service('flood')->isAllowed('monad.quote',10,3600))$state->setErrorByName('details','Please try again later.');
 }
 public function submitForm(array &$form,FormStateInterface $state){
   $row=['created'=>time()];
   foreach(['name','email','topic','details'] as $k)$row[$k]=$state->getValue($k);
   \Drupal::database()->insert('monad_quotes')->fields($row)->execute();
   \Drupal::service('flood')->register('monad.quote',3600);
   $this->messenger()->addStatus('Thank you. Your enquiry has been received.');
   $state->setRedirect('monad.contact');
 }
}
