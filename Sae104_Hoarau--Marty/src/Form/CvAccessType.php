<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\NotBlank;

class CvAccessType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('prenom', TextType::class, [
                'label' => 'Prénom',
                'constraints' => [new NotBlank(message: 'Veuillez saisir votre prénom.')],
                'attr' => ['class' => 'form-control', 'placeholder' => 'Ex. : Camille'],
            ])
            ->add('nom', TextType::class, [
                'label' => 'Nom',
                'constraints' => [new NotBlank(message: 'Veuillez saisir votre nom.')],
                'attr' => ['class' => 'form-control', 'placeholder' => 'Ex. : Dupont'],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Adresse e-mail',
                'constraints' => [
                    new NotBlank(message: 'Veuillez saisir votre adresse e-mail.'),
                    new Email(message: 'Veuillez saisir une adresse e-mail valide.'),
                ],
                'attr' => ['class' => 'form-control', 'placeholder' => 'camille.dupont@exemple.fr'],
            ])
            ->add('organisation', TextType::class, [
                'label' => 'Entreprise / Recruteur / Établissement',
                'required' => false,
                'attr' => ['class' => 'form-control', 'placeholder' => 'Optionnel'],
            ])
            ->add('format', ChoiceType::class, [
                'label' => 'Format souhaité',
                'choices' => [
                    'Version imprimable / Enregistrer en PDF' => 'pdf',
                    'Version texte / DOCX simplifié' => 'docx',
                ],
                'attr' => ['class' => 'form-select'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => null,
        ]);
    }
}