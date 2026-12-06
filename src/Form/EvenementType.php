<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Evenement;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class EvenementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        // contraintes de l'affiche : 2 Mo max et seulement des images
        $contraintesAffiche = [
            new Assert\File(
                maxSize: '2M',
                mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                maxSizeMessage: 'L\'affiche ne doit pas dépasser 2 Mo.',
                mimeTypesMessage: 'L\'affiche doit être une image JPG, PNG ou WEBP.',
            ),
        ];

        // à l'ajout l'affiche est obligatoire, à la modification non
        if ($options['affiche_obligatoire']) {
            $contraintesAffiche[] = new Assert\NotNull(message: 'L\'affiche est obligatoire.');
        }

        $builder
            ->add('titre', TextType::class, [
                'label' => 'Titre',
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
            ])
            ->add('dateEvenement', DateTimeType::class, [
                'label' => 'Date et heure',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])
            ->add('lieu', TextType::class, [
                'label' => 'Lieu',
            ])
            ->add('nbPlaces', IntegerType::class, [
                'label' => 'Nombre de places',
            ])
            ->add('prix', MoneyType::class, [
                'label' => 'Prix',
                'currency' => 'EUR',
            ])
            ->add('categorie', EntityType::class, [
                'class' => Categorie::class,
                'choice_label' => 'nom',
                'label' => 'Catégorie',
                'placeholder' => 'Choisir une catégorie',
            ])
            // champ non relié à l'entité : on gère le fichier dans le contrôleur
            ->add('afficheFichier', FileType::class, [
                'label' => 'Affiche (image)',
                'mapped' => false,
                'required' => $options['affiche_obligatoire'],
                'constraints' => $contraintesAffiche,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Evenement::class,
            'affiche_obligatoire' => true,
        ]);
    }
}
