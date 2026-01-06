<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(
                'lastName',
                TextType::class,
                [
                    'empty_data' => '',
                    'trim' => false,
                ]
            )
            ->add(
                'firstName',
                TextType::class,
                [
                    'empty_data' => '',
                    'trim' => false,
                ]
            )
            ->add(
                'email',
                EmailType::class,
                [
                    'empty_data' => '',
                    'trim' => false,
                ]
            )
            // ->add('password')
            // ->add('role')
            // ->add('photo')
            ->add(
                'bio',
                TextareaType::class,
                [
                    'empty_data' => '',
                    'trim' => false,
                    'required' => false,
                    'attr' => [
                        'rows' => 4,
                    ],
                ]
            )
            ->add(
                'phone',
                TelType::class,
                [
                    'empty_data' => '',
                    'trim' => false,
                ]
            )
            ->add(
                'university',
                TextType::class,
                [
                    'empty_data' => '',
                    'trim' => false,
                ]
            )
            ->add(
                'educationLevel',
                TextType::class,
                [
                    'empty_data' => '',
                    'trim' => false,
                ]
            )
            ->add(
                'plainPassword',
                PasswordType::class,
                [
                    'required' => false,
                    'mapped' => false,
                    'attr' => ['autocomplete' => 'new-password'],
                    'constraints' => [
                        new NotBlank(message: 'Veuillez entrer un mot de passe', groups: ['creation']),
                        new Length(min: 4, minMessage: 'Votre mot de passe doit faire au moins 4 caractères'),
                    ],
                ]
            )
            ->add('avatarFile', FileType::class, [
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new File(
                        maxSize: '1024k',
                        mimeTypes: [
                            'image/png',
                            'image/jpeg',
                        ],
                        mimeTypesMessage: 'Image invalide'
                    ),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
