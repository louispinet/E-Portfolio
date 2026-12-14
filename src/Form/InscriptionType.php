<?php

namespace App\Form;

use App\Form\Model\Inscription;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Formulaire d'inscription avant le telechargement du CV.
 * Les libelles sont des cles traduites dans messages.fr.yaml / messages.en.yaml.
 */
final class InscriptionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('prenom', TextType::class, ['label' => 'inscription.prenom', 'attr' => ['autocomplete' => 'given-name']])
            ->add('nom', TextType::class, ['label' => 'inscription.nom', 'attr' => ['autocomplete' => 'family-name']])
            ->add('email', EmailType::class, ['label' => 'inscription.email', 'attr' => ['autocomplete' => 'email']])
            ->add('organisation', TextType::class, [
                'label' => 'inscription.organisation',
                'required' => false,
                'attr' => ['autocomplete' => 'organization'],
            ])
            ->add('consentement', CheckboxType::class, ['label' => 'inscription.consentement'])
            ->add('envoyer', SubmitType::class, ['label' => 'inscription.envoyer', 'attr' => ['class' => 'btn-success']]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Inscription::class]);
    }
}
