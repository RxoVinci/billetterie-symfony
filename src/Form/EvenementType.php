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
                maxSizeMessage: 'evenement.affiche.trop_lourde',
                mimeTypesMessage: 'evenement.affiche.mauvais_type',
            ),
        ];

        // à l'ajout l'affiche est obligatoire, à la modification non
        if ($options['affiche_obligatoire']) {
            $contraintesAffiche[] = new Assert\NotNull(message: 'evenement.affiche.obligatoire');
        }

        $builder
            ->add('titre', TextType::class, [
                'label' => 'form.titre',
            ])
            ->add('description', TextareaType::class, [
                'label' => 'form.description',
            ])
            ->add('dateEvenement', DateTimeType::class, [
                'label' => 'form.date',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])
            ->add('lieu', TextType::class, [
                'label' => 'form.lieu',
            ])
            ->add('nbPlaces', IntegerType::class, [
                'label' => 'form.nb_places',
            ])
            ->add('prix', MoneyType::class, [
                'label' => 'form.prix',
                'currency' => 'EUR',
            ])
            ->add('categorie', EntityType::class, [
                'class' => Categorie::class,
                'choice_label' => 'nom',
                'label' => 'form.categorie',
                'placeholder' => 'form.choisir_categorie',
            ])
            // champ non relié à l'entité : on gère le fichier dans le contrôleur
            ->add('afficheFichier', FileType::class, [
                'label' => 'form.affiche',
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
