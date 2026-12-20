import ScopedUnitReport from '@/components/scoped-unit-report';

type Props = Omit<React.ComponentProps<typeof ScopedUnitReport>, 'scope'>;

export default function FakultasLaporan(props: Props) {
    return <ScopedUnitReport {...props} scope="fakultas" />;
}
