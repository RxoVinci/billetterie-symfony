<?php

namespace App\Form;

use App\Entity\Utilisateur;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'form.nom',
            ])
            ->add('prenom', TextType::class, [
                'label' => 'form.prenom',
            ])
            ->add('email', EmailType::class, [
                'label' => 'form.email',
            ])
            // le mot de passe n'est pas relié à l'entité car on doit le hasher avant
            ->add('plainPassword', PasswordType::class, [
                'label' => 'form.mot_de_passe',
                'mapped' => false,
                'attr' => ['autocomplete' => 'new-password'],
                'constraints' => [
                    new Assert\NotBlank(message: 'utilisateur.mdp.obligatoire'),
                    new Assert\Length(min: 6, max: 4096, minMessage: 'champ.trop_court'),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Utilisateur::class,
        ]);
    }
}
