"use client"

import { useState } from "react"
import { Button } from "@/components/ui/button"
import { Card, CardContent, CardFooter } from "@/components/ui/card"
import { Badge } from "@/components/ui/badge"
import { ShoppingBag, Clock } from "lucide-react"

const products = [
  {
    id: 1,
    name: "Premium Cricket Bat",
    category: "Cricket",
    image: "https://images.unsplash.com/photo-1531415074968-036ba1b575da?w=400&h=400&fit=crop",
    buyPrice: 2499,
    rentPrice: 100,
  },
  {
    id: 2,
    name: "Professional Football",
    category: "Football",
    image: "https://images.unsplash.com/photo-1614632537197-38a17061c2bd?w=400&h=400&fit=crop",
    buyPrice: 1299,
    rentPrice: 50,
  },
  {
    id: 3,
    name: "Football Studs",
    category: "Football",
    image: "https://images.unsplash.com/photo-1511886929837-354d827aae26?w=400&h=400&fit=crop",
    buyPrice: 1999,
    rentPrice: 80,
  },
  {
    id: 4,
    name: "Badminton Racket Set",
    category: "Badminton",
    image: "https://images.unsplash.com/photo-1617083934551-ac1f1c072cc0?w=400&h=400&fit=crop",
    buyPrice: 899,
    rentPrice: 40,
  },
  {
    id: 5,
    name: "Cricket Gloves",
    category: "Cricket",
    image: "https://images.unsplash.com/photo-1624526267942-ab0ff8a3e972?w=400&h=400&fit=crop",
    buyPrice: 799,
    rentPrice: 30,
  },
  {
    id: 6,
    name: "Goalkeeper Gloves",
    category: "Football",
    image: "https://images.unsplash.com/photo-1579952363873-27f3bade9f55?w=400&h=400&fit=crop",
    buyPrice: 699,
    rentPrice: 25,
  },
]

export function ProShop() {
  const [mode, setMode] = useState<"buy" | "rent">("buy")

  return (
    <section id="shop" className="bg-background py-20">
      <div className="container mx-auto px-4">
        {/* Header */}
        <div className="mb-12 text-center">
          <Badge className="mb-4 bg-primary/20 text-primary hover:bg-primary/30">
            <ShoppingBag className="mr-1 h-3 w-3" />
            Pro Shop
          </Badge>
          <h2 className="text-3xl font-bold tracking-tight text-foreground md:text-4xl">
            Gear Up for <span className="text-primary">Victory</span>
          </h2>
          <p className="mx-auto mt-4 max-w-2xl text-muted-foreground">
            Buy or rent premium sports equipment at the best prices in Pune
          </p>
        </div>

        {/* Toggle */}
        <div className="mb-10 flex justify-center">
          <div className="inline-flex rounded-xl border border-border bg-secondary/50 p-1.5">
            <Button
              variant="ghost"
              className={`rounded-lg px-6 py-2 transition-all ${
                mode === "buy"
                  ? "bg-primary text-primary-foreground hover:bg-primary hover:text-primary-foreground"
                  : "text-muted-foreground hover:bg-secondary hover:text-foreground"
              }`}
              onClick={() => setMode("buy")}
            >
              <ShoppingBag className="mr-2 h-4 w-4" />
              Buy Gear
            </Button>
            <Button
              variant="ghost"
              className={`rounded-lg px-6 py-2 transition-all ${
                mode === "rent"
                  ? "bg-primary text-primary-foreground hover:bg-primary hover:text-primary-foreground"
                  : "text-muted-foreground hover:bg-secondary hover:text-foreground"
              }`}
              onClick={() => setMode("rent")}
            >
              <Clock className="mr-2 h-4 w-4" />
              Rent Gear
            </Button>
          </div>
        </div>

        {/* Product Grid */}
        <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          {products.map((product) => (
            <Card
              key={product.id}
              className="group overflow-hidden border-border/50 bg-card transition-all duration-300 hover:border-primary/50 hover:shadow-lg hover:shadow-primary/10"
            >
              {/* Image */}
              <div className="relative aspect-square overflow-hidden bg-secondary/30">
                <img
                  src={product.image || "/placeholder.svg"}
                  alt={product.name}
                  className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110"
                />
                <Badge className="absolute left-3 top-3 bg-secondary text-foreground">
                  {product.category}
                </Badge>
              </div>

              <CardContent className="p-4">
                <h3 className="mb-2 font-semibold text-foreground">{product.name}</h3>
                
                <div className="flex items-baseline gap-1">
                  {mode === "buy" ? (
                    <>
                      <span className="text-2xl font-bold text-primary">₹{product.buyPrice.toLocaleString()}</span>
                    </>
                  ) : (
                    <>
                      <span className="text-2xl font-bold text-primary">₹{product.rentPrice}</span>
                      <span className="text-sm text-muted-foreground">/day</span>
                    </>
                  )}
                </div>
              </CardContent>

              <CardFooter className="border-t border-border/50 p-4">
                <Button className="w-full bg-primary text-primary-foreground hover:bg-primary/90">
                  {mode === "buy" ? "Add to Cart" : "Rent Now"}
                </Button>
              </CardFooter>
            </Card>
          ))}
        </div>

        {/* View All Link */}
        <div className="mt-10 text-center">
          <Button variant="outline" size="lg" className="border-border bg-transparent text-foreground hover:bg-secondary hover:text-foreground">
            View Full Collection
          </Button>
        </div>
      </div>
    </section>
  )
}
