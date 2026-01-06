<?php

namespace App\Form;

use App\Entity\Reservation;
use App\Entity\Review;
use App\Repository\ReservationRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReviewType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $user = $options['user'];
        $housing = $options['housing'];

        $builder
            ->add('rating', NumberType::class, [
                'empty_data' => 0,
            ])
            ->add('comment', TextareaType::class, [
                'empty_data' => '',
            ])
            ->add('reservation', EntityType::class, [
                'class' => Reservation::class,
                'choice_label' => function (Reservation $reservation) {
                    return 'Séjour du ' . $reservation->getStartDate()->format('d/m/Y') .
                        ' au ' . $reservation->getEndDate()->format('d/m/Y');
                },
                'query_builder' => function (ReservationRepository $r) use ($user, $housing) {
                    return $r->createQueryBuilder('r')
                        ->where('r.user = :user')
                        ->andWhere('r.housing = :housing')
                        ->setParameter('user', $user)
                        ->setParameter('housing', $housing)
                        ->orderBy('r.startDate', 'DESC');
                },
            ])
//            ->add('reviewDate')
//            ->add('reservation', EntityType::class, [
//                'class' => Reservation::class,
//                'choice_label' => 'id',
//            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Review::class,
            'user' => null,
            'housing' => null,
        ]);
    }
}
