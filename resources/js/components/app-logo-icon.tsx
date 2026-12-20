import type { ImgHTMLAttributes } from 'react';

export default function AppLogoIcon(props: ImgHTMLAttributes<HTMLImageElement>) {
    return <img src="/assets/logo_unsur.png" alt="Logo Universitas Suryakancana" {...props} />;
}
