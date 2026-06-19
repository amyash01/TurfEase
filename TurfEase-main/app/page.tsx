import { Navbar } from "@/components/navbar"
import { Hero } from "@/components/hero"
import { TurfGrid } from "@/components/turf-grid"
import { Tournaments } from "@/components/tournaments"
import { ProShop } from "@/components/pro-shop"
import { Footer } from "@/components/footer"

export default function Home() {
  return (
    <main className="min-h-screen bg-background">
      <Navbar />
      <Hero />
      <TurfGrid />
      <Tournaments />
      <ProShop />
      <Footer />
    </main>
  )
}
