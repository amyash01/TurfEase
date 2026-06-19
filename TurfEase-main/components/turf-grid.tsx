"use client"

import Image from "next/image"
import { Button } from "@/components/ui/button"
import { Badge } from "@/components/ui/badge"
import { Card, CardContent, CardFooter } from "@/components/ui/card"
import { MapPin, Star, Clock } from "lucide-react"

const turfs = [
  {
    id: 1,
    name: "Striker's Arena",
    image: "/images/turf-football.jpg",
    sport: "5v5 Football",
    location: "Near Wadia College, Pune",
    price: 800,
    rating: 4.8,
    availability: "Available Now",
  },
  {
    id: 2,
    name: "Century Cricket Nets",
    image: "/images/turf-cricket.jpg",
    sport: "Cricket Nets",
    location: "Koregaon Park, Pune",
    price: 600,
    rating: 4.9,
    availability: "Available Now",
  },
  {
    id: 3,
    name: "Shuttle Zone",
    image: "/images/turf-badminton.jpg",
    sport: "Badminton",
    location: "Viman Nagar, Pune",
    price: 400,
    rating: 4.7,
    availability: "2 slots left",
  },
  {
    id: 4,
    name: "All Stars Multi-Sport",
    image: "/images/turf-multi.jpg",
    sport: "Multi-Sport",
    location: "Hadapsar, Pune",
    price: 1000,
    rating: 4.6,
    availability: "Available Now",
  },
]

export function TurfGrid() {
  return (
    <section id="book" className="bg-background py-20">
      <div className="container mx-auto px-4">
        {/* Header */}
        <div className="mb-12 flex flex-col items-center justify-between gap-4 md:flex-row">
          <div>
            <h2 className="text-3xl font-bold tracking-tight text-foreground md:text-4xl">
              Top Rated <span className="text-primary">Turfs</span>
            </h2>
            <p className="mt-2 text-muted-foreground">
              Hand-picked venues with the best facilities in Pune
            </p>
          </div>
          <Button variant="outline" className="border-border bg-transparent text-foreground hover:bg-secondary hover:text-foreground">
            View All Turfs
          </Button>
        </div>

        {/* Grid */}
        <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
          {turfs.map((turf) => (
            <Card
              key={turf.id}
              className="group overflow-hidden border-border/50 bg-card transition-all duration-300 hover:border-primary/50 hover:shadow-lg hover:shadow-primary/10"
            >
              {/* Image */}
              <div className="relative aspect-[4/3] overflow-hidden">
                <Image
                  src={turf.image || "/placeholder.svg"}
                  alt={turf.name}
                  fill
                  className="object-cover transition-transform duration-500 group-hover:scale-110"
                />
                <div className="absolute inset-0 bg-gradient-to-t from-card via-transparent to-transparent" />
                
                {/* Sport Badge */}
                <Badge className="absolute left-3 top-3 bg-primary text-primary-foreground">
                  {turf.sport}
                </Badge>
                
                {/* Rating */}
                <div className="absolute right-3 top-3 flex items-center gap-1 rounded-full bg-background/80 px-2 py-1 backdrop-blur-sm">
                  <Star className="h-3 w-3 fill-primary text-primary" />
                  <span className="text-xs font-medium text-foreground">{turf.rating}</span>
                </div>
              </div>

              <CardContent className="p-4">
                <h3 className="mb-2 font-semibold text-foreground">{turf.name}</h3>
                
                <div className="mb-3 flex items-center gap-1 text-sm text-muted-foreground">
                  <MapPin className="h-4 w-4" />
                  <span>{turf.location}</span>
                </div>

                <div className="flex items-center gap-1 text-sm text-primary">
                  <Clock className="h-4 w-4" />
                  <span>{turf.availability}</span>
                </div>
              </CardContent>

              <CardFooter className="flex items-center justify-between border-t border-border/50 p-4">
                <div>
                  <span className="text-xl font-bold text-foreground">₹{turf.price}</span>
                  <span className="text-sm text-muted-foreground">/hr</span>
                </div>
                <Button size="sm" className="bg-primary text-primary-foreground hover:bg-primary/90">
                  Book Now
                </Button>
              </CardFooter>
            </Card>
          ))}
        </div>
      </div>
    </section>
  )
}
