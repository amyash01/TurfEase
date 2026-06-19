"use client"

import { useState } from "react"
import Image from "next/image"
import { Button } from "@/components/ui/button"
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select"
import { Calendar } from "@/components/ui/calendar"
import { Popover, PopoverContent, PopoverTrigger } from "@/components/ui/popover"
import { CalendarIcon, Search } from "lucide-react"
import { format } from "date-fns"

export function Hero() {
  const [date, setDate] = useState<Date>()
  const [sport, setSport] = useState("")
  const [location, setLocation] = useState("")

  return (
    <section className="relative min-h-[90vh] overflow-hidden">
      {/* Background Image */}
      <div className="absolute inset-0">
        <Image
          src="/images/hero-turf.jpg"
          alt="Sports turf field at night"
          fill
          className="object-cover"
          priority
        />
        <div className="absolute inset-0 bg-gradient-to-b from-background/70 via-background/50 to-background" />
        <div className="absolute inset-0 bg-gradient-to-r from-background/80 to-transparent" />
      </div>

      {/* Content */}
      <div className="container relative z-10 mx-auto flex min-h-[90vh] flex-col items-center justify-center px-4 py-20">
        <div className="max-w-4xl text-center">
          {/* Badge */}
          <div className="mb-6 inline-flex items-center gap-2 rounded-full border border-primary/30 bg-primary/10 px-4 py-2">
            <span className="h-2 w-2 animate-pulse rounded-full bg-primary" />
            <span className="text-sm font-medium text-primary">50+ Premium Turfs in Pune</span>
          </div>

          {/* Headline */}
          <h1 className="mb-6 text-4xl font-bold tracking-tight text-foreground sm:text-5xl md:text-6xl lg:text-7xl">
            <span className="text-balance">Play Your Game.</span>
            <br />
            <span className="text-primary">Anywhere in Pune.</span>
          </h1>

          {/* Subheadline */}
          <p className="mb-12 text-lg text-muted-foreground md:text-xl">
            Book cricket nets, football turfs, and badminton courts instantly. Join tournaments and gear up at the best prices.
          </p>
        </div>

        {/* Search Widget */}
        <div className="w-full max-w-4xl">
          <div className="rounded-2xl border border-border/50 bg-card/80 p-4 shadow-2xl backdrop-blur-xl md:p-6">
            <div className="grid gap-4 md:grid-cols-4">
              {/* Sport Select */}
              <div className="space-y-2">
                <label className="text-sm font-medium text-muted-foreground">Select Sport</label>
                <Select value={sport} onValueChange={setSport}>
                  <SelectTrigger className="h-12 border-border/50 bg-secondary/50 text-foreground">
                    <SelectValue placeholder="Choose sport" />
                  </SelectTrigger>
                  <SelectContent className="bg-card text-foreground">
                    <SelectItem value="cricket">Cricket</SelectItem>
                    <SelectItem value="football">Football</SelectItem>
                    <SelectItem value="badminton">Badminton</SelectItem>
                  </SelectContent>
                </Select>
              </div>

              {/* Location Select */}
              <div className="space-y-2">
                <label className="text-sm font-medium text-muted-foreground">Location</label>
                <Select value={location} onValueChange={setLocation}>
                  <SelectTrigger className="h-12 border-border/50 bg-secondary/50 text-foreground">
                    <SelectValue placeholder="Choose area" />
                  </SelectTrigger>
                  <SelectContent className="bg-card text-foreground">
                    <SelectItem value="mundhwa">Mundhwa</SelectItem>
                    <SelectItem value="kothrud">Kothrud</SelectItem>
                    <SelectItem value="viman-nagar">Viman Nagar</SelectItem>
                    <SelectItem value="koregaon-park">Koregaon Park</SelectItem>
                    <SelectItem value="hadapsar">Hadapsar</SelectItem>
                  </SelectContent>
                </Select>
              </div>

              {/* Date Picker */}
              <div className="space-y-2">
                <label className="text-sm font-medium text-muted-foreground">Date</label>
                <Popover>
                  <PopoverTrigger asChild>
                    <Button
                      variant="outline"
                      className="h-12 w-full justify-start border-border/50 bg-secondary/50 text-left font-normal text-foreground hover:bg-secondary"
                    >
                      <CalendarIcon className="mr-2 h-4 w-4 text-muted-foreground" />
                      {date ? format(date, "PPP") : <span className="text-muted-foreground">Pick a date</span>}
                    </Button>
                  </PopoverTrigger>
                  <PopoverContent className="w-auto bg-card p-0" align="start">
                    <Calendar
                      mode="single"
                      selected={date}
                      onSelect={setDate}
                      initialFocus
                      disabled={(date) => date < new Date()}
                    />
                  </PopoverContent>
                </Popover>
              </div>

              {/* Search Button */}
              <div className="flex items-end">
                <Button className="h-12 w-full gap-2 bg-primary text-primary-foreground hover:bg-primary/90">
                  <Search className="h-4 w-4" />
                  Find Courts
                </Button>
              </div>
            </div>
          </div>
        </div>

        {/* Stats */}
        <div className="mt-12 grid grid-cols-3 gap-8 text-center md:gap-16">
          <div>
            <div className="text-2xl font-bold text-primary md:text-3xl">50+</div>
            <div className="text-sm text-muted-foreground">Premium Turfs</div>
          </div>
          <div>
            <div className="text-2xl font-bold text-primary md:text-3xl">10K+</div>
            <div className="text-sm text-muted-foreground">Happy Players</div>
          </div>
          <div>
            <div className="text-2xl font-bold text-primary md:text-3xl">24/7</div>
            <div className="text-sm text-muted-foreground">Instant Booking</div>
          </div>
        </div>
      </div>
    </section>
  )
}
